# Morocco

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Tax, business and historical identifiers in Asia and Africa](../guide/asia-and-africa.md)

- [Electronic national identity card (CNIE)](#ma-cnie-provenance)
- [Moroccan code postal](#ma-code-postal-provenance)
- [Moroccan common enterprise identifier (ICE)](#ma-ice-provenance)
- [Moroccan ordinary biometric passport](#ma-passport-qualification)

<a id="ma-cnie-provenance"></a>

## Electronic national identity card (CNIE)

**BLOCKED on an issuer-qualified representation.** Law 04-20 attributes a “numéro national d’identité unique par personne physique” to the holder of the Carte Nationale d’Identité Electronique. Articles 4 and 5 place that number on the card and in its machine-readable data. The optical zone also has a separate “numéro de série du support”. The card access number (CAN), civil-record sequence, pre-application receipt, passport number and company ICE each identify something different. The Director General of National Security issues and renews the card under implementing decree 2-20-521. These identity and field distinctions are **SOURCED**. [Law 04-20, arts. 1 and 4–5, official French text](https://documentationjuridiquemarocaine.gov.ma/ar/bo-en-ligne/view/37310), [implementing decree, arts. 1–2 and 7](https://www.sgg.gov.ma/BO/bo_ar/2020/BO_6908_Ar.pdf), [DGSN digital identity portal](https://www.identitenumerique.ma/faq.html)

The 2007 law 35-06 already assigned one national number per person. Its specification of machine-readable control characters concerned data in that zone. The 2020 law distinguishes those controls from the visible national number and provides transitional validity for older cards. Neither enactment supplies a national-number serial range, prefix alphabet or control equation. [Law 35-06, arts. 1 and 5, reproduction of the enacted text](https://citizenshiprightsafrica.org/wp-content/uploads/2007/12/Maroc-Loi-no-35-06-instituant-la-carte-nationale-didentite-electronique.pdf), [Law 04-20, arts. 5 and 16–17](https://documentationjuridiquemarocaine.gov.ma/ar/bo-en-ligne/view/37310)

A concrete counterexample to a five- or six-digit minimum comes from the Finance Ministry’s 2020 instructions. They illustrate **B12**, **B123** and **B123456** in a CIN field and tell the user to append zeros to a cash-withdrawal PIN when the CIN contains fewer than four digits. That padding belongs to the payment PIN. The examples give no exhaustive letter count, numeric width or policy for leading zeros on the CNIE. [Ministry of Economy and Finance, informal-sector payment instructions](https://www.finances.gov.ma/Fr/Pages/detail-actualite.aspx?fiche=5005)

The national number’s complete alphabet, canonical spelling and meaningful bounded series across generations remain **UNSOURCED** in the reviewed DGSN, legislative and receiving materials. An inferred prefix/length pattern risks rejecting short numbers, while a permissive MRZ-field expression could accept a card serial or other identifier. A dated DGSN numbering instruction or a competent interface specification identifying this field and its permitted range would support reconsideration. No validator or Faker is registered. No holder records or identity service were queried.

<a id="ma-code-postal-provenance"></a>

## Moroccan code postal

`ma.code_postal` · `Stdnum\MA\CodePostal`

`ma.code_postal` represents the Moroccan code postal.

Barid Al-Maghrib defines the national field as “Le code postal est un identifiant à 5 chiffres.” Its diagram identifies a routing zone, province and a three-digit component for a municipality, sector, establishment or major customer. The last position distinguishes categories. The diagram does not enumerate an exhaustive rejecting range for any position. The UPU sheet gives 52000 for Errachidia and 25005 for a Khouribga post office box agency. Five contiguous ASCII digits are **SOURCED**. [Barid Al-Maghrib postal code structure](https://www.codepostal.ma/code_postal.aspx) · [Barid Al-Maghrib coding diagram](https://www.codepostal.ma/images/structure_code.gif) · [UPU country addressing sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/marEn.pdf)

Keep every digit as text. Address lines, the box number and province or account ownership are separate. The contract covers the field used by the Moroccan postal operator. No territorial selector or ownership determination follows from a match. The Faker draws two digits 00–99 between a fixed 10 prefix and a final 0, a subset anchored by the Rabat routing example 10000. Unallocated combinations can pass.

<a id="ma-ice-provenance"></a>

## Moroccan common enterprise identifier (ICE)

**Related fields.** Keep the nine enterprise digits and supply both the four-digit establishment and the two control digits to `withEstablishment()`. The [OMPIC field diagram](../guide/asia-and-africa.md#business-records-and-fixtures) distinguishes these parts. A shared base alone cannot confirm a branch.

`ma.ice` · `Stdnum\MA\Ice`

Fifteen decimal digits comprising nine enterprise, four establishment and two control positions.

**PARTIAL.** Decree 2-11-63 of 20 May 2011 established the *identifiant commun de l’entreprise*. Article 5 covers legal persons, their branches and natural persons. OMPIC assigns the ICE to new legal persons at the negative-certificate stage. The Direction générale des impôts assigns it to new individual entrepreneurs. Existing enterprises obtained it through the ICE platform. OMPIC dates mandatory use on official documents to 1 July 2016. Company and Person are both possible facets. RC, IF, CNSS and tax registrations retain their own identities. [Decree, Bulletin officiel 5952, pp. 1690–91](https://www.sgg.gov.ma/BO/bo_fr/2011/bo_5952_fr.pdf), [OMPIC issuer guide][source-1]

- **Width, alphabet and fields.** **SOURCED.** OMPIC states “L’Identifiant Commun de l’Entreprise est composé de 15 positions” and enumerates nine for the enterprise, four for its establishments and two for controls. The public procurement guide instructs suppliers to enter the ICE “en 15 chiffres”. The regional chamber confirms all three decimal fields. Accept fifteen contiguous ASCII digits, preserving leading zeros in every field. Reject the nine-digit company component and incomplete or separated strings. [OMPIC examples][source-1], [procurement guide, p. 2](https://www.marchespublics.gov.ma/ressources/guides/Mode_operatoire_PMP_Entreprise_11_10_2023.pdf), [Laâyoune-Sakia El Hamra Chamber](https://www.ccislaayoune.ma/ccislaayoune/fr/ice-gov-ma-tout-savoir-sur-lidentifiant-commun-de-lentreprise-au-maroc/).

- **Control pair and allocation.** **UNSOURCED** for an issuer equation or exhaustive allocation ranges. OMPIC gives two worked spellings with the same nine-digit enterprise and final pair while the establishment changes by one. A universal modulus-97 check over all fifteen positions would reject the issuer's illustration. Retain both control positions and allow every decimal pair. Decree 2-11-63, OMPIC, the chamber and the procurement specification give no qualified arithmetic for this parser. Unissued combinations and mistyped keys can pass. [OMPIC illustrations][source-1].

The fixtures cover both published illustrative patterns and synthetic boundaries. Neither example is designated a reusable test allocation. String conversion and JSON return canonical text. Select the masked format for display.  No registration lookup was performed.

**Enterprise component.** On a validated full ICE, `$ice->rawEnterpriseComponent()` explicitly discloses positions 1–9 as a string, including every leading zero. Call it only when the application authorizes disclosure. The four establishment positions and final control pair remain part of the full ICE. The component has no standalone validation, registration, detection, generation or persistence contract. [Protected identifiers](../guide/serialization.md)

**Upstream comparison.** The pinned JavaScript `ma.ice9` validates a nine-digit string independently after cleaning input, including spaces and periods. Its tests cover leading zeros, width and alphabet. The pinned Python `ma.ice` removes spaces and requires the full ICE to have remainder zero modulo 97. OMPIC's two illustrations have remainders 43 and 46 respectively. Extraction follows OMPIC's field layout and preserves the existing full ICE grammar. [JavaScript implementation](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/ma/ice9.ts), [JavaScript tests](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/ma/ice9.spec.ts), [Python implementation](https://github.com/arthurdejong/python-stdnum/blob/52d316200c347b4f3d2b61a77ce746f3d28a3815/stdnum/ma/ice.py)

**Native generation.**

Nine enterprise digits, four establishment digits and two opaque control digits of a complete ICE. Draw 0–999999999, 0–9999 and 0–99 in order, padding to nine, four and two places. The library varies all three fields independently. No control equation, real enterprise or establishment linkage is certified. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="ma-passport-qualification"></a>

## Moroccan ordinary biometric passport

**BLOCKED, 24 November 2026.** The evidence identifies the assigned passport
number and the two-part structure of a historical biometric number. The
character set for each part remains insufficiently qualified to register a
validator or Faker.

**Field identity and generations.**

- **2009 ordinary book.** Morocco’s Decree 2-08-310 of 23 October 2008,
  art. 4, enumerates the printed “numéro, les dates de délivrance et
  d’expiration du passeport” separately from the CNIE, document type P and
  country code MAR. The machine-readable zone also carries the document
  number. The adjacent ICAO control is outside that number. Art. 7 made
  separate provision for a temporary document without the electronic module.
  PRADO classifies MAR-AO-02001 as ordinary with first issue on 15 December
  2009. Its identifier 02001 describes the model.
  [Original decree, Bulletin officiel 5680, p. 1407](https://www.sgg.gov.ma/BO/bo_fr/2008/bo_5680_fr.pdf),
  [PRADO 2009 ordinary](https://www.consilium.europa.eu/prado/en/MAR-AO-02001/index.html).
- **Two separate application references.** The Interior Ministry’s guide
  identifies the dossier number on the deposit receipt as the application
  tracking reference. The Finance Ministry describes the electronic stamp
  as a “série de 16 chiffres” delivered by SMS for payment of the fee.
  Neither supplies evidence for the assigned passport number.
  [Application guide](https://www.passeport.ma/Procedure/GuideAuMaroc),
  [Finance Ministry electronic stamp notice](https://www.finances.gov.ma/fr/pages/detail-actualite.aspx?fiche=2594).
- **2026 model and transition.** Decree 2.26.551 of 15 July 2026, published
  16 July, replaces arts. 2–5 of the 2008 decree. Revised art. 4 separately
  specifies the document number and CNIE. Art. 2 of the amending decree
  repeals former arts. 7–8. Art. 3 permits continued issue of the earlier
  model pending general deployment and preserves existing books until expiry.
  The amended field list gives no character counts or allocation rules. The
  evidence does not date actual first issue or general deployment of that
  model. Pre-biometric ordinary books also lack a qualified grammar.
  [Bulletin officiel 7526, pp. 4426–4427](https://www.sgg.gov.ma/BO/AR/3111/2026/BO_7526_ar.pdf).

**Numbering evidence and its limits.**

- **Legal field and generation.** **SOURCED** by the decrees; PRADO identifies the 2009 ordinary book.

- **Historical structural split.** **CORROBORATED**. The World Bank’s Morocco ID4D diagnostic draws on the ministry’s passport division. Table 5, p. 21, names “ePassport” and reports “2 (issuance location) + 7 (serial number of document)”. Its overarching column says “Structure of Digits”, but includes alphanumeric identifiers. The specific row gives no alphabet for either part. [World Bank diagnostic, table 5 and annex 2](https://documents1.worldbank.org/curated/en/363901472492458796/pdf/Morocco-ID4D-Diagnostics-WebV42018.pdf).

- **Alphabet and competing widths.** **UNSOURCED** as mandatory rules. The 2009 specimen shows an SP series and seven decimal positions. Its published reproduction can be compared to the visual field and adjacent MRZ digit. Separately, the Foreign Ministry protocol form labels eight input boxes “N° de passeport ordinaire”; the form also has a separate old official-passport field. Its date and target ordinary model are unspecified. It establishes a receiving layout, not an eight-character assignment rule. [Specimen reproduction, p. 50](https://www.id06.se/wp-content/uploads/2022/06/Referenslista-av-Pass-och-Nationella-ID-som-kan-skannas-for-ID06-2.0-kort-ver.10.2.pdf), [Ministry protocol form](https://www.chambredesconseillers.ma/docs/cartableconseiller/استمارة%20طلب%20جواز%20السفر%20البيومتري%20الرسمي.pdf).

- **Prefix, zeros, allocation, control and Faker.** **UNSOURCED**. Neither an SP illustration nor the two-position location description establishes a mandatory prefix, full letter alphabet, constraints on leading zeros, a national check digit or a constructive series.

An eight- or nine-character national rule could reject another generation.
Accepting arbitrary ASCII strings would include unrelated CNIEs or
administrative references. The current decision leaves Moroccan ordinary
passports unavailable to callers. Reopen on a competent model-specific
numbering specification or independently confirmed field rules for both
parts. No personal issued-population test or nonassignment mechanism was
available.

**Open questions**

**SOURCE_BLOCKED.** The official renewal guidance distinguishes the old passport number from its application receipt. The approved 2026 design and the earlier model can overlap. The World Bank’s ministry-based two-plus-seven split gives no characters for either component. The specimen’s SP is one location-series observation. [Passport service procedure](https://www.passeport.ma/Procedure/GuideAuMaroc) · [World Bank table 5](https://documents1.worldbank.org/curated/en/363901472492458796/pdf/Morocco-ID4D-Diagnostics-WebV42018.pdf)

stdnum-js 1.16.0 accepts the complete cleaned field matching `[A-Z]{1,2}[0-9]{6,7}`. The module cites PRADO, OFAC, a commercial verifier and Wikipedia. Its tests admit AB or ZX plus six digits and UZ plus seven. Its one-letter and six-digit alternatives cannot be derived from the historical two-plus-seven evidence. The unchanged specs in 1.16.0 and 1.17.5 contain 4 positive and 5 negative validation cases and one formatting case. No fixture identifies an issued class or generation. [Implementation](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/ma/passport.ts) · [Tests](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/ma/passport.spec.ts) · [Comparison normalization, checksum and Python coverage](travel-and-post.md#national-passport-numbers)

**Reopen on new evidence only.** A source tying both alphabet and numeric positions to the historical ordinary family or the deployed successor. Validation and native generation remain blocked.

[source-1]: https://www.ompic.ma/fr/identifiant-commun-de-lentreprise
