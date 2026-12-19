# Reality corpora — origin and redistribution basis

`CorpusReplayTest` and `bin/reality-check` replay these files offline. The
`expectation` field distinguishes issued examples from official test numbers
and deliberately malformed numbers. Issued examples can come from an issuing
authority, an official register or a publication by the registered organisation.
Each file's `source` block records the source, retrieval date and selection
or processing details. See also [NOTICE.md](../../../NOTICE.md) and
[REUSE.toml](../../../REUSE.toml).

- **Open data.** Skatteverket's test numbers, the Latvian VAT register and
  the Luxembourg e-invoicing roster use CC0 1.0. The DGFiP VAT dataset uses
  Licence Ouverte 2.0. The table and sections below give attribution and
  source-specific terms.
- **Individual registration facts.** Some samples use public statements or
  individual register observations. MIT covers the project's own selection and
  metadata. Where an external dataset supplies the values, its terms still
  apply. The files distinguish historical VIES confirmations from observations
  drawn from a national dataset. Eligibility for a live check says nothing
  about whether one was performed.
- **Privacy.** Skatteverket reserves its test numbers against assignment to
  real people. Other samples cover organisations, instruments and malformed
  numbers. The `personal_data` entries explain the selection limits.

| Corpus | Values | Origin | Retrieved | Basis |
|---|---|---|---|---|
| `se-personnummer-issued.json` | 42,614 | Skatteverket, open dataset of test personnummer (RowStore `b4de7df7-…`) | 2026-07-21 | CC0 1.0 (`dcterms:license` of the dataset's distributions); 43,895 rows yield 42,939 distinct values. Excluding 325 future-dated values leaves 42,614. Membership rechecked on 2026-10-27. «Testpersonnummer får användas av alla» — «det kommer aldrig att användas till riktiga personer» |
| `se-samordningsnummer-issued.json` | 3,762 | Skatteverket, open dataset of test samordningsnummer (RowStore `9f29fe09-…`) | 2026-07-21 | CC0 1.0, as above. The dataset contains 4,088 distinct values, of which 326 future-dated values were excluded |
| `lv-vat-register-issued.json` | 253 | Valsts ieņēmumu dienests, VAT-payer register «PVN maksātāji», data.gov.lv | 2026-10-25 | CC0 1.0 (dataset `license_id`); organisations only (fiscal representatives, foreign establishments, VAT groups) |
| `lu-legal-matricule-issued.json` | 8 | CTIE, e-invoicing Peppol roster (`LU_MD_eFacturation_liste_OSP-Peppol_ID.json`) | 2026-07-21 | the roster is listed on data.public.lu under CC0 by the Ministère de la Digitalisation; legal persons only |
| `fr-vat-issued.json` | 3 | DGFiP, «Numéros de TVA intracommunautaires français», data.economie.gouv.fr | 2026-07-21 | three rows of a Licence Ouverte 2.0 dataset — attribution: *DGFiP, numéros de TVA intracommunautaires français, data.economie.gouv.fr, export of 2026-07-21*; organisations only |
| `ie-vat-issued.json` | 1,458 | TED notices (793), CORDIS organisation records (517), the EU Financial Transparency System (143) and Wikidata (5), confirmed by VIES | 2026-10-23 | Legal entities and public bodies, with one dated source link and VIES result per number. European Union, TED procurement notices (free commercial and non-commercial reuse), European Union, CORDIS organisation records (CC BY 4.0), European Commission, DG Budget, Financial Transparency System (CC BY 4.0), Wikidata contributors (CC0). Selected and normalized registration facts. See `NOTICE.md`. |
| `dk-vat-se-numbers-issued.json` | 12 | Skattestyrelsen's VAT-number look-up («Tjek danske momsnumre»); each confirmed by VIES | 2026-10-25 | facts (twelve look-ups); public hospitals and foreign companies only |
| `be-vat-structurally-invalid.json` | 3 | KBO/BCE's answer that each number is malformed | 2026-07-20 | facts about three numbers allocated to no one; no register data about any enterprise. FPS Economy prohibits re-use of data made available via KBO Public Search; these files hold none |
| `at-`, `be-`, `bg-`, `cy-`, `cz-`, `de-`, `dk-`, `ee-`, `es-`, `fi-`, `gr-`, `hr-`, `hu-`, `it-`, `lt-`, `lu-`, `lv-`, `mt-`, `nl-`, `pl-`, `pt-`, `ro-`, `se-`, `si-`, `sk-vat-issued.json` | 2–21 each | company VAT numbers from corporate publications, register listings and, in Lithuania, directories using Registrų centras or VMI data. Each was confirmed by VIES | 2026-07-20 | facts; large corporate registrations only |

## Australian, Norwegian and US corporate identifiers

These five corpora contain
56 issued legal-organisation identifiers and no real natural-person identifiers.
Format-only examples and generated unit/Faker values are not issuance evidence.
These finite samples support only the observed populations.

| Corpus | Values | Issuer evidence | Redistribution basis |
| --- | --- | --- | --- |
| `au-abn-issued.json` | 3 | ASIC current APUB legal-company extract, independently confirmed in ABR | CC BY 3.0 AU; ASIC attribution in the file and `NOTICE.md`; ABR confirmation retained as bounded factual observations |
| `au-acn-issued.json` | 4 | ASIC current APUB company records | CC BY 3.0 AU; same attribution |
| `au-arbn-issued.json` | 4 | ASIC current RACN records; the issuer's help file explicitly identifies the ACN column as ARBN for this type | CC BY 3.0 AU; same attribution |
| `no-organisasjonsnummer-issued.json` | 40 | Brønnøysund's public API, restricted to AS and ASA corporations | NLOD 2.0; issuer attribution in the file and `NOTICE.md` |
| `us-ein-issued.json` | 5 | IRS EO BMF, restricted to `ORGANIZATION=1` corporations | Minimal factual identifiers from the issuer; no whole-dataset relicensing claim |

`../builders/geographic.py` reproduces the files from retained official captures;
its Australian companion replays both the raw CKAN selection and ABR identity
confirmation. Builders reject missing required records rather than silently
producing a smaller corpus. Capture files remain outside this repository. The
corpus source blocks describe legal-form filtering, dates, endpoints and limits.
No public personal existence service was used; the [identifier references](../../../docs/reference/README.md) document
the resulting evidence gaps. No non-EU type participates in VIES.

## Norwegian VAT-context evidence

`no-vat-issued.json` contains four VAT-positive corporate AS/ASA registrations from
Brønnøysundregistrene. Their VAT status was checked separately from organisation-number assignment.

The official API's strict boolean `registrertIMvaregisteret` and corporate forms
were independently checked on all four records. The observation times are
2026-11-08T06:34:02.797718Z (AS) and 2026-11-08T06:34:03.294899Z (ASA).
The corpus derives MVA notation locally and retains only numbers, corporate form,
status, official record URLs, timestamps, qualification and attribution. It does
not copy addresses, roles, contacts or sole-trader data. The negative corporate
status control stays outside the positive corpus; its marked core is structurally
valid. Status is an observation at a time, not perpetual registration proof.

Contains data from Brønnøysundregistrene under
[NLOD 2.0](https://data.norge.no/nlod/no/2.0), filtered and projected and supplemented
with MVA notation; no endorsement is implied. The minimal capture is
`../builders/captures/no-vat-brreg.json`; `../builders/no_vat.py` reproduces the corpus
and offers an explicit bounded refresh of only the approved filtered queries.
See the builder's help for exact flags. Ordinary tests never make these requests.
Generated values are never submitted to an authority.

`VatRealityRouting` partitions all issued national VAT corpora. VIES requires an
actual registered VAT type, EU jurisdiction and both NationalVatNumber and
ExistenceVerifiable capabilities. The eligible set contains 29 EU files with 1,813 values,
including both DK and both LV siblings and Italy. Norway has no implemented live
provider: CLI output names its file, source, count and UTC observations as
**offline-only authority evidence**. It contributes to no live-confirmed, invalid,
unavailable or indeterminate count. Offline replay includes every corpus, and the
national VAT evidence floor includes Norway. A VIES transport failure remains
inconclusive. NO is not an EU VAT delegate and no Brreg VIES adapter is supplied.

## Companies House company-number representations

`gb-company-number-issued.json` contains twelve fixed corporate registration
observations, independently retrieved from official company-overview URLs.
The set includes historical zero-leading numeric and modern first-digit-1
numbers; SC, NI, OC, SO, NC, LP and FC representations; pre-partition R; the
SL00911A partnership suffix; and the IP00525R registered-society entry indexed
by Companies House. The last directs readers to the FCA: it establishes the
Companies House displayed representation, without conflating the FCA's own
number or an FCA-only registration with a Companies Act company. FC020152 is
the Companies House registration, distinct from its foreign home-register number.

Each observation retains only the labelled company number, corporate name,
registration category, exact official overview URL, response digest and retrieval
UTC. No officers, PSCs, private people, addresses, dates of birth, role records,
filings or bulk downloads are retained. Current active status and allocation
dates are deliberately absent. These observations do not establish exhaustive
history, assignment of arbitrary strings, incorporation eligibility or tax status.
No generated unit or Faker value was sent to any register.

Attribution: **Companies House, Find and update company information**. The
[Companies House public-task/copyright guidance](https://www.gov.uk/government/publications/companies-house-accreditation-to-information-fair-traders-scheme/public-task-copyright-and-crown-copyright)
separates Crown-authored OGL material from public-register statutory disclosure,
which may contain third-party copyright. Only minimal factual registrations are
selected here; no blanket open-data licence, raw-page reproduction, filing reuse
or authority endorsement is asserted. MIT covers this project's selection,
metadata and builder. `NOTICE.md` and `REUSE.toml` retain this qualification.

`../builders/gb_company_number.py` reproduces all corpus bytes from the committed
minimal capture `../builders/captures/gb-company-number-ch.json`, validates exact
fixed record correspondence and refuses additional personal/raw fields. Explicit
acquisition is restricted to the twelve fixed overview URLs and new output paths,
preserving earlier dated evidence. `../builders/test_gb_company_number.py` supplies
offline positive/negative controls. Ordinary tests make no network requests.

These observations support the recorded number formats. VAT registration has separate evidence.

## National GB VAT corporate evidence

`gb-vat-issued.json` holds three separately qualified issuer observations from
HMRC's public [Check a UK VAT number](https://www.gov.uk/check-uk-vat-number)
HTML service: Tesco PLC, John Lewis PLC and Royal Mail Group Ltd. The target
numbers were discovered in the companies' own public terms/contact pages,
identified per row in `../builders/captures/gb-vat-hmrc.json`; those publications
alone establish no HMRC issuance or registration. Each actual public HMRC result
said **Valid UK VAT number** and supplied the returned VAT number and registered
business name. Separate current Companies House overview records supply the
company number, exact name and public/private limited-company classification.
Royal Mail's HMRC name ends LTD, while Companies House spells LIMITED; both exact
observations are retained, without an invented exact-name equality.

HMRC pages were retrieved at **2026-11-08T15:01:34.036635Z**, **15:01:35.099285Z**
and **15:01:36.083863Z**. Their separately displayed search-completion times are
14:58, 15:00 and 15:00 GMT. Retrieval is not claimed to be the moment a new live
register lookup completed; the service can return a previously completed result.
These are dated positive public-service observations, not perpetual active-status
proof or formation evidence for every historical/special/branch allocation.

This used the normal unauthenticated public HTML form, without the optional
requester/proof-of-check fields. The authenticated HMRC API was not accessed,
and no credentials, API client or production status adapter were created.
Only three fixed corporate VAT numbers were eligible for acquisition; no Faker,
unit specimen, sole trader or personal number was submitted. Addresses, cookies,
CSRF fields, raw pages, officers and other unnecessary data are discarded.
Response digests attach to the actual dated HTTP responses, not reconstructed
pages. The capture contains only minimal corporate/result facts and attribution.

Attribution: **HM Revenue & Customs (HMRC), public Check a UK VAT number service;
Companies House, Find and update company information**. Crown copyright is
acknowledged. The HMRC service footer offers OGL v3.0 except where otherwise
stated; this small factual extraction asserts no blanket licence for the VAT
register, corporate discovery pages or Companies House filing content. MIT
covers this project's selection, surrounding metadata and builder, without
relicensing authority facts or implying endorsement. See `NOTICE.md` and the
capture's reuse/modification notices.

`../builders/gb_vat.py` reproduces the corpus offline from the minimal capture.
Its optional acquisition uses only the same three public HTML form targets and
Companies House URLs, refuses overwriting old evidence, and fails closed on
changed identities, nonpositive results, missing fields or corporate forms.
`../builders/test_gb_vat.py` and physical fault controls test qualification without
network calls. Ordinary tests replay these dated observations offline only.

British VAT registrations are replayed offline. EU VAT registrations have their own VIES partition.

## Global LEI

`global-lei-issued.json` contains three fixed GLEIF legal-organisation records: GLEIF,
JPMorgan Chase & Co., and JPMorgan Chase Bank, National Association. GLEIF's own
identity page and JPMorgan's public LEI disclosure independently identify the
organisations. The public API supplied exact names, ELF codes, initial/update dates,
API v1/CDF 3.1 identity and distinct entity/registration statuses at the retained
UTC observations. Golden Copy publication time is separately recorded. The two
2012 assignments retain non-00 fifth/sixth characters.

Public LEI reference data is CC0 1.0 under GLEIF's published data service terms.
This does not relicense ISO standards or unrelated documents. The committed builder
`../builders/global_lei.py --check` reproduces the bounded corpus from the minimal
capture; ordinary replay is offline. No generated LEI, natural person, sole trader,
address, officer or full index was queried or retained. Parsing proves no assignment,
identity or current status. The library checks LEIs offline.

## Bounded ISIN instrument observations

`global-isin-issued.json` retains four public instrument facts attributed to
Deutsche Börse, BASF and LVMH: ISIN, published name/type, URL, source version/date
and retrieval time in UTC. It is global/offline-only and is never routed to VIES. The
fixed observations establish identity at the recorded source, without a present
trading/status or settlement claim.
Rebuild with `python3 tests/Reality/builders/global_isin.py`; this consumes the
minimal committed capture and performs no network request. Publisher text,
prices, images, ownership, customer data and bulk ANNA data are not retained.
Minimal factual observations are individually attributed; no content/database
licence or ISO relicensing is claimed. See [global isin provenance](../../../docs/reference/banking-and-securities.md#global-isin-provenance).

## French SIREN and SIRET observations

`fr-siren-issued.json` holds three public administrative/corporate legal units:
INSEE, SNCF and La Poste. `fr-siret-issued.json` holds their four establishments,
including La Poste00048 (ordinary Luhn) and00051 (the sourced alternate-control
case). Exact government business-search URLs, legal categories, source update
contexts and retrieval time in UTC are retained. The INSEE avis service independently
confirmed both La Poste records; arithmetic is not an issuance lookup.

Attribution: INSEE Sirene data through API Recherche Entreprises / Annuaire des
Entreprises, observed9November2026. Only identifier/name/category/date facts are
selected; no officer, address, sole-trader, activity or status fields are retained.
Minimal factual selection does not relicense source publications or bulk registers.
`python3 tests/Reality/builders/fr_sirene.py --check` reproduces both corpora from
the committed minimal capture without network access. Neither type routes to VIES
or adds a production live lookup. See [French SIREN](../../../docs/reference/fr.md#fr-siren-provenance), [French SIRET](../../../docs/reference/fr.md#fr-siret-provenance) for control scope and limitations.


Three corpora contain six published authority and organisation facts:
RIK's own agency code (one static contact-page observation), ČSÚ's institutional
IČO on the ROS manual cover, and four AJPES FRUCTAL entity/unit examples. Builders
live in `tests/EE/Registrikood/`, `tests/CZ/Ico/` and `tests/SI/Maticna/` respectively.
They fetch fixed public documentation or an agency contact page, never registry
queries. Source/version/response identities and limited factual reuse are recorded
in each corpus; no source publication or general register licence is redistributed.
These bounded witnesses do not establish complete historical or alphabetic-unit
coverage, current registration or universal absence of false negatives. [Estonian Registrikood structural identity](../../../docs/reference/ee.md#ee-registrikood-provenance), [Czech IČO and historical control exceptions](../../../docs/reference/cz.md#cz-ico-provenance), [Slovenian matična številka](../../../docs/reference/si.md#si-maticna-provenance)
record those open risks. Existing corpus values and source observations are intact.

## Indian GSTIN institutional issuance

`in-gstin-issued.json` contains one minimal historical institutional witness:
IIT Delhi's `07AAATI0393L1ZI`, printed on its own published
[government registration certificate](https://ird.iitd.ac.in/static/media/GST-Registration-Certificate.8f25c17611ef7a33848b.pdf).
Page1 names Government of India and Government of Delhi, Form GST REG-06 and
the institutional legal name, with issue date21July2017. The institution's
[vendor-registration information](https://ird.iitd.ac.in/static/media/Information%20for%20Vendor%20Registration.ca7680401aac31d44cd3.pdf)
independently repeats that code and establishes its statutory institutional
context. This is historical issuance evidence, not a current status observation.

Rebuild with `TMPDIR=<managed-data-temp> python3 tests/IN/Gstin/build-issued.py
--fetch --self-test --out=<new-corpus-path>`. The builder reads only page1 of each
fixed official PDF and discriminates six actual altered-input controls. It never
queries a register, submits an identifier or reads personal records. Retained
facts are the institutional identifier, printed date and source identity/digests;
people, addresses, signatures and annexes are discarded. Attribution is to the
governments named on the certificate and IIT Delhi IRD. This isolated public
fact does not assert a blanket licence for the documents or a complete issued
population. No source prose, logo or database is redistributed. The sample does
not establish GSTIN arithmetic, category completeness or the status of any
other value. The existing formation illustration remains a separate fixture.

## Egyptian tax registration and Icelandic VAT registration

`eg-tn-issued.json` records a corporate tax registration number published in the Egyptian Gazette. `is-vsk-issued.json` records two corporate registrations from historical Icelandic tax-authority extracts. The Icelandic evidence includes both a leading-zero five-digit number and a six-digit number. Each file identifies its source and the scope of the observation. Both corpora run in the offline VAT partition. [Egyptian TRN provenance](../../../docs/reference/eg.md#eg-tn-provenance), [Icelandic VSK provenance](../../../docs/reference/is.md#is-vsk-provenance)

The Faroese V-number corpus records the six-digit registrations published by TAKS and the National Library for their own institutions. Both observations replay offline. [Faroese V-number provenance](../../../docs/reference/fo.md#fo-vn-provenance)

The Andorran NRT corpus preserves the exact institutional spelling on the government's invoicing guidance. [NRT provenance](../../../docs/reference/ad.md#ad-nrt-provenance)

## Japanese qualified invoice issuers and Omani VAT registrations

The Japanese corpus records Ishioka’s published general-account and waterworks registrations. The Omani corpus records Bank Muscat’s decimal VATIN from its Tax Authority certificate and Sohar International’s terminal-X VATIN from the bank’s own notice. Each corpus retains two public institutional facts, with document digests and the field used for each observation. Both run in the offline VAT partition. [Ishioka notice](https://www.city.ishioka.lg.jp/shigoto_sangyo_machi/shikoto_sangyo/ishioka_invoice.html) · [Bank Muscat certificate](https://www.meethaq.om/en/about/Documents/VAT.pdf) · [Sohar International notice](https://www.sib.om/vat)
