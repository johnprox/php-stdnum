# NOTICE

php-stdnum is licensed under the MIT License (see `LICENSE`). This NOTICE records
third-party data bundled in the distribution and the authorities its reference
data is sourced from.

## Indian PAN/GSTIN and Mexican RFC

The structural rules and isolated illustrations are attributed to the Indian
Income Tax Department, CBIC/GSTN and SAT in the Indian and Mexican source records. One historical GST
registration fact for the statutory Indian Institute of Technology Delhi is
retained from its publicly hosted government Form GST REG-06 certificate dated
21 July 2017. Its source URLs, digests and scope are in the Reality corpus;
there is no current-status assertion or personal record. Full publications,
certificates, logos and foreign validator code are not bundled or relicensed.
MIT covers the independent implementation, selection, metadata and builders.

## REGON, Finnish Business ID and Swedish organisation number

The rules are independently implemented from the authorities in the Polish, Finnish and Swedish source records.
GUS's published BIR and Skatteverket's named organisation-control routines supply
technical arithmetic evidence; their JavaScript bundles are neither copied nor
distributed. Finnish arithmetic is expressly stated in Decree 288/2001 and Vero's
2023 technical note. No external stdnum implementation supplies normative rules
or runtime dependencies.

Five minimal public government-body identity facts, attributed to GUS/NFZ,
Verohallinto, Skatteverket and SCB, are kept solely in the Reality corpora.
Unit and Oracle vectors are constructed or explicitly illustrative. MIT covers
this project's selection, metadata and builders, not source publications,
application code or a bulk register. No blanket authority-data licence is asserted.

## ISMN structural and publication facts

ISMN formation facts and five isolated illustrations are attributed to the
International ISMN Agency (Users Manual fifth revised edition, 2016, current
resources/ranges and the historical Latvian 2006 manual) and Library of Congress
U.S. ISMN Agency/MARC 024. Two minimal G. Henle Verlag title/identifier/product
observations retain their exact page URLs and retrieval times in
`tests/Global/Ismn/observed-publications.json`. They are separate from synthetic
vectors and certify no complete catalogue, current availability or rights.
MIT covers project metadata, selection, builders and independent implementation;
no protected standard/manual, directory, score, image, catalogue or source prose
is bundled or relicensed. See [global ismn source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/publications-and-products.md#global-ismn-provenance).

## International banking format facts

The IBAN validator uses the national formats published by **SWIFT, ISO 13616 Registration Authority, IBAN Registry Release 103**, 17 September 2026. For each of the 89 country codes, the runtime table gives the IBAN length, the national BBAN pattern and the positions of the bank and any separately specified branch identifier. The project constructs its own test accounts. The original publications and their illustrative accounts remain outside the repository. [Registry listing](https://www.swift.com/standards/standards-resources) · [PDF](https://www.swift.com/sites/default/files/files/iban-registry_4.pdf) · [TXT](https://www.swift.com/sites/default/files/files/iban-registry_2.txt)

The national authorities retain their rights in the format information they contribute. Under §5.2 of the ISO 13616 IBAN Registration Procedures, each grants third parties a non-exclusive, royalty-free licence to use the published information. The project relies on that grant to implement the national formats. MIT covers the project's own code. SWIFT's publication and any separate rights in the compiled registry remain subject to their own terms. [Registration Procedures, §§5.1–5.2](https://www.swift.com/sites/default/files/files/swift_standards_guidelines_ibanregitrationprocedures-1.pdf#page=4) · [SWIFT website terms](https://www.swift.com/about-us/legal/online-services/swift-website-terms-use)

BIC structure is independently implemented from ISO 9362:2022 identification and
SWIFT's BIC Policy/Registration Procedures, both internally 31 March 2026.
The 25 former ISO country strings are attributed to the German National Library's
ISO 3166-3 table, 28 January 2020, page 8. Their BIC-retention use is explicitly
broad library policy, not a directory fact; see [global bic source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/banking-and-securities.md#global-bic-provenance).

MIT covers this project's implementation, selection, metadata and builders.
It does not relicense ISO/SWIFT/DNB publications or assert a blanket licence for
their databases. Only necessary technical facts and minimal illustrative values
are included; protected full standards, directories and publications stay outside
the repository. No copied third-party validator implementation is used.

## Bundled reference data: Belfiore (codice catastale) table

The [Belfiore generator](https://github.com/php-stdnum/php-stdnum/blob/main/bin/generate-belfiore.php) builds `resources/it/belfiore.php` from
three snapshots under `resources/it/`:

- **`belfiore.comuni.tsv`** — Italian municipality catastale codes.
  Source: **Agenzia delle Entrate**, *Tabella dei codici catastali dei comuni*
  (T4), <https://www1.agenziaentrate.gov.it/servizi/codici/ricerca/VisualizzaTabella.php?ArcName=00T4>.
  Official public data of the Italian Revenue Agency. The publication states no
  licence, so it is open data by operation of law: the Codice dell'Amministrazione
  Digitale (D.Lgs. 82/2005), art. 52, comma 2, releases as open data what a public
  administration publishes without a licence, unless it concerns personal data, and
  the table holds only municipality codes and names. Attribution: Agenzia delle
  Entrate. `LICENSES/LicenseRef-AdE-T4.txt` carries the article texts and links, and
  `resources/it/README.md` summarises them.
- **`belfiore.esteri.tsv`** — foreign-state catastale (`Z`) codes.
  Source: **ISTAT**, *Codici delle unità territoriali estere* (report 469
  "Storico Paesi esteri"), column `COD_AT`,
  <https://www.istat.it/it/archivio/6747>. Published by the Italian National
  Institute of Statistics under the Creative Commons Attribution 4.0 licence (ISTAT's
  legal notice, <https://www.istat.it/note-legali/>: *"Salvo diversa indicazione,
  tutti i contenuti pubblicati su questo sito sono soggetti alla licenza Creative
  Commons – Attribuzione – versione 4.0"*); attribution: ISTAT.
- **`belfiore.esteri-historical.tsv`** — a small set of pre-1990 ceased foreign
  states (e.g. South Vietnam, Tanganyika) that no current machine-readable
  official source covers. These rows are retained from prior data so that a
  person born in such a territory keeps the place code recorded in their fiscal
  code. They originate from **reducktion/socrates** (`ItalyRegionsList`), used as
  data under the MIT License, whose notice is reproduced below. A provenance TODO
  to re-confirm each against an official pre-1990 Agenzia/ISTAT source is recorded
  in `resources/it/belfiore.esteri-historical.tsv` and [the source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/it.md#it-codice-fiscale-provenance).

### reducktion/socrates — MIT License

    MIT License

    Copyright (c) 2020 Alexandre Olival and João Cruz

    Permission is hereby granted, free of charge, to any person obtaining a copy
    of this software and associated documentation files (the "Software"), to deal
    in the Software without restriction, including without limitation the rights
    to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
    copies of the Software, and to permit persons to whom the Software is
    furnished to do so, subject to the following conditions:

    The above copyright notice and this permission notice shall be included in all
    copies or substantial portions of the Software.

    THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
    IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
    FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
    AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
    LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
    OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
    SOFTWARE.

## Licence information for every file

Project-owned code is licensed under MIT. Bundled third-party resources retain the terms recorded below and in `REUSE.toml`.

The repository follows the [REUSE specification](https://reuse.software/).
`REUSE.toml` identifies copyright holders and licences for files without their
own SPDX headers. The corresponding licence texts are in [LICENSES/](LICENSES/).

The repository's Code of Conduct adapts Contributor Covenant 2.1 by Coraline
Ada Ehmke and the Contributor Covenant contributors. The project supplies its
own enforcement contact. The upstream text is licensed under Creative Commons
Attribution 4.0 International. [Version 2.1 text](https://github.com/EthicalSource/contributor_covenant/blob/8a3be1350b07f38b53bbc7073f765a48c4c53ce1/content/version/2/1/code_of_conduct.md) · [Upstream licence](https://github.com/EthicalSource/contributor_covenant/blob/8a3be1350b07f38b53bbc7073f765a48c4c53ce1/LICENSE.md)

## Test data (not in the distribution)

The distributed package excludes `tests/`. The reality corpora
(`tests/Reality/corpora/*.json`) include company VAT numbers confirmed by EU
VIES, national register extracts, public statements by registered organisations,
official test numbers and a small set of malformed Belgian numbers.
Each file's `source` block identifies the publication or service and the
retrieval date. Skatteverket’s published test numbers, the Latvian State Revenue
Service VAT register and the Luxembourg CTIE e-invoicing roster are supplied
under CC0 1.0. See the [corpus guide](https://github.com/php-stdnum/php-stdnum/blob/main/tests/Reality/corpora/README.md)
and the individual files for attribution, observation dates and source terms.

The French VAT fixture selects three registration facts from *DGFiP, Numéros de TVA intracommunautaires français*, export of 21 July 2026. [Dataset](https://data.economie.gouv.fr/explore/dataset/numeros-de-tva-intracommunautaires-francais/), [Licence Ouverte 2.0](https://www.etalab.gouv.fr/licence-ouverte-open-licence/).

The Irish fixture selects organisation VAT numbers and records their normalization, source and VIES verification. It contains 793 observations from European Union TED procurement notices, 517 from European Union CORDIS organisation records, 143 from the European Commission, DG Budget, Financial Transparency System, and five from Wikidata contributors. CORDIS and FTS are credited under CC BY 4.0. Wikidata structured data is CC0. TED permits commercial and non-commercial reuse of procurement notices. [TED terms](https://ted.europa.eu/en/legal-notice), [CORDIS terms](https://cordis.europa.eu/about/legal), [Commission reuse notice](https://commission.europa.eu/legal-notice_en), [Wikidata licensing](https://www.wikidata.org/wiki/Wikidata:Licensing).

The Bitcoin comparison fixture (`tests/Oracle/fixtures/global-bitcoin.json`) uses published address test data. The BIP-173 and BIP-350 example address data is credited to Pieter Wuille and Greg Maxwell under BSD-2-Clause. The Bitcoin Core address test data is copyright 2009–2025 The Bitcoin Core developers and Bitcoin Developers, under MIT. [Bitcoin source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/banking-and-securities.md#global-bitcoin-provenance)

## Geographic formation and development-only corpora

Australian company/body formation is independently expressed from Australian
Securities and Investments Commission, *Datastream Messages Specification* v2.80,
2 August 2021, Appendix B. ASIC authorship is acknowledged; no implementation
source or specification document is bundled.

The three AU issued-organisation corpora under `tests/Reality/corpora/` contain a
bounded selection from ASIC's Company Dataset, sourced 7 November 2026 through
[data.gov.au](https://data.gov.au/data/dataset/asic-companies), licensed under
Creative Commons Attribution 3.0 Australia. ABNs were additionally confirmed by
the ABR. Attribution and query scope are retained in each file; ASIC does not
endorse this library. `LICENSES/CC-BY-3.0-AU.txt` supplies the licence terms.

The Norwegian organisation corpus contains 40 AS/ASA records from
Brønnøysundregistrene under NLOD 2.0, with attribution and no endorsement implied;
see `LICENSES/NLOD-2.0.txt`. The US EIN corpus retains five minimal factual
corporation records from the IRS EO Business Master File, with IRS attribution
and no whole-dataset relicensing claim. None includes natural-person identifiers
or sole traders. Tests/corpora are development evidence, excluded from the normal
production archive; the core remains framework independent and MIT licensed.

The Norwegian VAT-context corpus contains four independently qualified AS/ASA
VAT-positive Brønnøysundregistrene API observations of 8 November 2026, under
[NLOD 2.0](https://data.norge.no/nlod/no/2.0). Contains data from
Brønnøysundregistrene; filtered/projected and supplemented with derived MVA
notation; no endorsement is implied. Official sources and UTC observations are
retained in each evidence row. The accompanying minimal acquisition capture also
retains one corporate false-status control, never positive issued evidence.
Addresses, roles, contacts and sole-trader records are excluded. Observation
status is temporal and does not strengthen structural parsing or Faker guarantees.

## Companies House corporate development evidence

The British company-number corpus retains twelve fixed public legal-entity
registration observations from Companies House, *Find and update company
information*, retrieved 8 November 2026. Only company number, exact corporate
name, registration category, official overview URL, UTC observation and response
digest survive. It includes a registered-society entry indexed by Companies
House and referring users to the FCA; that observation concerns the Companies
House representation and is no FCA registration or Companies Act incorporation
claim. The overseas company's FC number is its Companies House number, distinct
from its foreign home-register identifier. No officers, PSCs, home addresses,
dates of birth, roles, documents or natural-person identifiers are retained.

Attribution: **Companies House, Find and update company information**. The
authority's [public-task and copyright guidance](https://www.gov.uk/government/publications/companies-house-accreditation-to-information-fair-traders-scheme/public-task-copyright-and-crown-copyright)
distinguishes Crown-authored material under the Open Government Licence from
statutory disclosure of the public register, with third-party copyright retained.
This bounded selection contains minimal factual registration observations, with
no raw-page or filing redistribution and no blanket OGL licence claimed for the
register. MIT applies to this project's selection, surrounding metadata and
builder; no authority endorsement is implied. Exact record URLs and retrieval
times are retained in the corpus and its minimal acquisition capture. Ordinary
tests perform offline replay only; generated values are never queried.

## National GB VAT corporate development evidence

The three fixed GB VAT observations are minimal public facts retrieved from
HM Revenue & Customs' public Check a UK VAT number HTML service on 8 November
2026, separately corroborated as corporate entities by Companies House overview
name/form fields. HMRC returned a positive result, VAT number and registered
business name; independently published corporate numbers supplied the discovery
inputs. The exact returned names, separate Companies House names/forms, source
URLs, observation UTC, displayed search-completion time and response digests are
retained. Retrieval and displayed completion times are distinct. Addresses, raw
pages, session state, officers, sole traders and personal data are not retained.

Attribution: **HM Revenue & Customs (HMRC), public Check a UK VAT number service;
Companies House, Find and update company information**. Crown copyright is
acknowledged. The HMRC footer offers OGL v3.0 except where otherwise stated;
this isolated minimal factual extraction makes no blanket VAT-register,
Companies House filing or corporate-publisher licence claim. MIT covers this
project's selection, metadata and builder, without relicensing authority facts or
implying endorsement. Exact qualifications are in the corpus and its capture.
The normal public HTML form was used, without requester VAT/proof-of-check or
authentication. No restricted API was accessed. These are dated observations,
not ongoing registration guarantees. Ordinary tests replay them offline, GB is
never sent to VIES, and no production status adapter is introduced.

## Bounded GLEIF LEI reference data

The three fixed legal-organisation observations in `tests/Reality/corpora/global-lei-issued.json`
and its minimal capture contain public GLEIF LEI reference data under CC0 1.0,
subject to [GLEIF data service terms](https://www.gleif.org/en/meta/lei-data-terms-of-use).
Attribution: Global Legal Entity Identifier Foundation (GLEIF), observed 9 November 2026.
Only LEI, legal name/form, separate entity/registration statuses, versions and dated
facts are retained. No address, officer, sole trader, ownership graph or full index
is bundled. ISO publications retain their copyright and are not relicensed or copied.


## GS1 structural facts and development fixtures

GTIN width and control facts are independently implemented from GS1 AISBL,
*GS1 General Specifications*, release 26.0, ratified January 2026, sections 1.3.1,
2.1.3.3, 2.1.7.2 and 7.9.1. The attributed numeric format examples in development
fixtures come from GS1's *2D Barcodes at Retail Point-of-Sale Implementation
Guideline*, release 1.1.0, ratified December 2025, table 4-2. GS1 retains its rights;
no standard, diagram, barcode image or third-party implementation is bundled.
The family and identifier source records identify the bounded rules and contexts.
The library has no GS1 endorsement or product-assignment guarantee.

GLN and SSCC are independently implemented from the same standard's
sections 1.3.3–1.3.5, 3.3.1, 3.7.5–3.7.12, 4.5.1.3 and 7.9.1. Development fixtures
retain three isolated GLN illustrations from that standard and five separately
named SSCC illustrations from GS1 Denmark's public SSCC guidance, alongside
independent mathematical constructions. These facts grant no prefix licence,
GS1 assignment or database rights. No standard, substantial register extract,
barcode image or agency implementation is bundled. The GS1 source records retain attribution
and explicit allocation/existence limitations.

One development fixture records a minimal public FDA GUDID device-identifier
observation from NIH National Library of Medicine's AccessGUDID, with its source
URL, labeler and publication version. No product catalogue or private merchant
data is bundled; no current product-status or ownership claim follows.

## ISBN structural facts and bibliographic observations

ISBN controls are independently implemented from competent ISBN agencies:
National Library of Canada, *ISBN Users' Manual* (1984), and International ISBN
Agency, *ISBN Users' Manual*, seventh edition (2017; English revision 2018).
Development fixtures distinguish agency illustrations, arithmetic constructions
and three isolated public book-ISBN facts from the Canadian manual and OpenStax's
*Principles of Data Science* (Rice University, 2025). Their URLs, dates and reuse
boundaries remain with the observations. MIT covers project selection, metadata
and code; it does not relicense protected manuals, publisher text or databases.

The International ISBN Agency requires written permission to republish its range
message in original or converted formats. No substantial range data, protected
standard or publisher catalogue is bundled. Public access is not a redistribution
licence. No agency endorsement, publisher allocation or book-existence guarantee
is asserted, and no generated identifier is sent to a publisher/authority service.

## ISSN structural illustrations

Five isolated numeric illustrations in `tests/Global/Issn/native.generated.json`
and the source-adjudicated fixture are attributed to the ISSN International Centre
identification page and ISSN Manual, December 2024 edition, compiled
4 November 2026. GS1's separate 977 commercial illustration is attributed to its
support article. Project selection, metadata and independently constructed vectors
are MIT; this does not relicense ISSN/ISO/GS1 publications or the ISSN database.
No substantial registry extract or subscriber data is included. Released ISSN
Data has CC BY-NC-SA terms; Complete ISSN Data has separate subscription terms.

## Unicode graphic character data

`src/Global/Internal/DoiGraphic.php` derives the Unicode 17.0 general-category
facts from [UnicodeData.txt](https://www.unicode.org/Public/17.0.0/ucd/UnicodeData.txt).
Copyright © 1991–2026 Unicode, Inc. The data is used under the Unicode License V3,
reproduced in `LICENSES/Unicode-3.0.txt`. The generated expression and independent
builders are project code; this notice retains the data's attribution and licence.

## Payment card PAN test specimens

PAN arithmetic specimens are isolated historical ISO/IEC 7812 illustrations;
four exact sandbox specimens are attributed to the official
[Visa Acceptance testing guide](https://developer.visaacceptance.com/hello-world/testing-guide.html).
They are test data, with no cardholder, expiry, security code or live-payment
claim. Project selection, metadata and independent builders are MIT; no ISO/PCI
standard, payment-scheme dataset or substantial source publication is bundled or
relicensed. Source qualifications are in [the source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/banking-and-securities.md#global-payment-card-pan-provenance).

## RF Creditor Reference illustrations

RF implements ISO 11649:2009 independently. Minimal illustrative strings are
attributed to ISO's public preview, EPC069-12 v3.1, Finance Finland's October 2023
RF guide and Nordea's instructional example in the fixture metadata and
[global rf creditor reference source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/banking-and-securities.md#global-rf-creditor-reference-provenance). Those publications
retain their copyrights and are not bundled or relicensed. MIT covers the
independent code, metadata, selection and synthetic fixture builders. No real
invoice, account or payment dataset is included.

## Argentine CBU illustrations

The isolated illustrative CBU and worked control are attributed to Banco Central
de la República Argentina, Communication A 2741 section III 1.3.2 and CIMPRA 016
section 4. The publications retain their copyrights; no full source document,
bank directory, customer/account dataset or payment-service data is bundled or
relicensed. MIT covers the independent implementation, factual selection,
metadata and synthetic fixture builder. See [the source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ar.md#ar-cbu-provenance) and the fixture source notes.

## Argentine CVU structural facts

CVU formation follows BCRA's current SNP Servicios de Pago section 2.3 and A 7533,
with minimal attributed facts in [ar cvu source record](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ar.md#ar-cvu-provenance).
The independent fixtures are constructed from those rules; no complete numeric
CVU specimen was found in the reviewed primary sources. No customer data,
account dataset, complete regulatory PDF or external implementation is bundled.
CVU controls explicitly reuse the BCRA CBU procedure already attributed above.

## Belgian OGM/VCS and Swiss QR Reference

The independent implementations use mathematical formation rules from Febelfin's
AOS1 OGM-VCS v1.2 Final (27 July 2017) and SIX Interbank Clearing's QR-bill
Implementation Guidelines 2.3/2.4, including the Annex B recursive MOD10 table.
Isolated instructional reference specimens are attributed in the Belgian and Swiss payment-reference records and
the test READMEs. The project does not bundle or relicense the publications,
allocation data or payment records. MIT covers its implementation and independently
constructed test fixtures. Python ch.esr/be.ogm_vcs are comparison identities;
no LGPL implementation is bundled, linked or transcribed.

## NACE Rev. 2 and Rev. 2.1

The four maps in `resources/eu/nace-rev*.php` reproduce the European Union’s
English NACE activity codes and headings. Rev. 2 derives from Annex I to
Regulation (EC) No 1893/2006 (OJ L 393, 30 December 2006). Rev. 2.1 derives
from the Annex to Delegated Regulation (EU) 2023/137 (OJ L 19, 20 January
2023), with the English section U correction of 1 October 2025. © European
Union, 2006, 2023 and 2025. Commercial and non-commercial reuse of these legal
documents is permitted under the EUR-Lex legal notice. [Rev. 2](https://eur-lex.europa.eu/eli/reg/2006/1893/oj/eng) · [Rev. 2.1](https://eur-lex.europa.eu/eli/reg_del/2023/137/oj/eng) · [Corrigendum](https://eur-lex.europa.eu/eli/reg_del/2023/137/corrigendum/2025-10-01/oj/eng) · [Reuse terms](https://eur-lex.europa.eu/content/legal-notice/legal-notice.html?locale=en)

The project extracted the four hierarchy levels and English headings, removed
table layout and section prefixes, normalized whitespace, and expressed parent
relationships as PHP arrays in the published order. Eurostat’s SKOS distributions
independently confirm code membership and immediate parents. Eurostat explanatory
notes, correspondence tables and the Rev. 2 annex’s ISIC column are outside
these extracts. See [eu nace classification](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/eu.md#eu-nace-classification).

## GS1 Application Identifier syntax

The GS1 Barcode Syntax Dictionary dated 2026-01-27 is licensed under Apache
License 2.0. Copyright © 2020–2021 BWIPP project, © 2020–2021 Zint Project and
© 2021–2025 GS1 AISBL. The original dictionary is included in `resources/gs1`.
The generated PHP table expands ranges and component lengths and omits titles
and Digital Link metadata. GS1 General Specifications 26.0.0 carries separate
GS1 rights and is cited by the implementation. [Dictionary and origin notices](https://github.com/gs1/gs1-syntax-dictionary/blob/2026-01-27/gs1-syntax-dictionary.txt) · [Apache licence](LICENSES/Apache-2.0.txt) · [GS1 General Specifications](https://ref.gs1.org/standards/genspecs/26.0.0/)

The GS1 ISO catalog contains code elements only. ISO permits free use of its
country and currency codes. SIX Financial Information AG maintains the ISO 4217
list. The project extracted the distinct numeric elements from its 1 January
2026 Current Currency & Funds XML. Its publications and ISO standards retain
their own rights. [ISO code-use terms](https://www.iso.org/iso-4217-currency-codes.html) · [SIX lists and amendments](https://www.six-group.com/en/products-services/financial-information/market-reference-data/data-standards.html)

The country pairs derive from the MIT-licensed ISO 3166-1 ontology in OMG
Languages, Countries and Codes 1.2, © 2015–2021 Object Management Group, Inc.,
© 2015–2020 Adaptive Inc., © 2021 agnos.ai UK Ltd., © 2015–2021 Thematix
Partners LLC and © 2015–2017 Unisys. The project joined the assigned alpha-2
elements to their numeric codes, sorted the pairs and omitted names and
ontology metadata. [Versioned ontology](https://www.omg.org/spec/LCC/20211101/Countries/ISO3166-1-CountryCodes.rdf) · [MIT permission and warranty terms](LICENSES/MIT.txt) · [GS1 catalog qualification](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/publications-and-products.md#gs1-element-strings)

## Romanian and US economic activity catalogs

The Romanian National Institute of Statistics published the CAEN Rev. 2 and Rev. 3 class titles in the annexes to Orders 337/2007 and 377/2024. The package extracts the Romanian labels and joins wrapped lines. Article 9(b) of Law 8/1996 excludes official legislative and administrative texts from copyright. The immutable EU membership maps retain their existing attribution. [CAEN source and reproduction](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/ro.md#ro-caen-classification) · [Romanian official texts](LICENSES/LicenseRef-Romanian-Official-Texts.txt)

The U.S. Census Bureau publishes the 2022 United States NAICS national industry codes and titles for the Office of Management and Budget. The package selects the six-digit national entries in ascending code order and trims outer title whitespace. These federal works fall under 17 U.S.C. § 105(a). The project licenses its PHP representation under MIT. [US NAICS source and reproduction](https://github.com/php-stdnum/php-stdnum/blob/main/docs/reference/us.md#us-naics-2022) · [US government works](LICENSES/LicenseRef-US-Government-Work.txt)

## Eurostat NACE correspondences

`resources/eu/nace-matches.php` contains an extract from Eurostat,
[NACE Rev. 2](https://data.europa.eu/data/datasets/nace2) and
[NACE Rev. 2.1](https://data.europa.eu/data/datasets/nace2-1), © European Union,
2026 (scheme distributions issued 18 November 2026). The project extracted
SKOS close matches between these two schemes,
replaced URIs with published notation and sorted the target codes. Eurostat
is not responsible for this transformation or its use.
[Eurostat reuse conditions](https://ec.europa.eu/eurostat/help/copyright-notice) · [Local licence notice](LICENSES/LicenseRef-Eurostat-Metadata.txt)
