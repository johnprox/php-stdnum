# International postal routes

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Australia Post external routing](#australian-external-postal-routes)
- [Crown Dependency postcodes and overseas postal routes](#uk-related-postal-routes)
- [French overseas and Monaco postal routes](#french-and-monaco-postal-routes)
- [Nordic and neighbouring European postal routes](#nordic-and-european-postal-routes)
- [Postal routing](#postal-routing)
- [USPS ZIP routing for eight destinations](#usps-postal-routes)

<a id="australian-external-postal-routes"></a>

## Australia Post external routing

Australia Post identifies the field as its “current 4-digit numeric postcode system”. Its history dates national introduction to July 1967 and explains that the external allocations sit within the states coordinating mail. Its 1 September 2026 charges guide explicitly lists four external territories, including Heard Island and McDonald Islands. Customs or product rules can differ within the same addressing system. [Australia Post assignment policy](https://auspost.com.au/about-us/corporate-information/our-organisation/policies/assignment-of-postcodes) · [Postcode history](https://collectables.auspost.com.au/community-and-events/articles/postcodes-turn-50) · [Post charges, external territories](https://auspost.com.au/content/dam/auspost_corp/media/documents/post-guides/post-charges-guide-ms11.pdf)

| Destination | Published Australia Post field | Operational scope |
| --- | --- | --- |
| CC — Cocos (Keeling) Islands | 6799 | Western Australian routing. The postcode is separate from the WA address-line abbreviation. |
| CX — Christmas Island | 6798 | Indian Ocean destination on the Western Australian route. |
| HM — Heard Island and McDonald Islands | 7151 | Both localities appear under TAS in the operator’s postcode finder. The same code serves Australian Antarctic destinations. The Australian Antarctic Program records that Heard Island has no resident population. This allocation supports routing and charging only, with no inference of an ordinary staffed post office or regular delivery. |
| NF — Norfolk Island | 2899 | New South Wales routing. The operator’s own locality finder and charges guide both identify the island. |

Select `au.postcode` for all four. The existing selector accepts four ASCII digits, preserves significant zeros, and has identical raw and separated presentations. Its native Faker generates the Australia-wide structural domain. None of the territorial allocations justifies duplicating the selector or restricting it to a directory. Historic station occupancy, stamp arrangements and individual delivery services require their own evidence. [Heard and McDonald postcode results](https://auspost.com.au/postcode/7151) · [Australian Antarctic Program history](https://www.antarctica.gov.au/about-antarctica/history/stations/heard-island-and-mcdonald-islands/) · [Norfolk Island postcode](https://auspost.com.au/postcode/norfolk-island) · [Australian postcode](au.md#au-postcode-provenance)

<a id="uk-related-postal-routes"></a>

## Crown Dependency postcodes and overseas postal routes

Three Crown Dependencies use the postcode field covered by `gb.postcode`. Seven other destinations have documented destination codes or mailing instructions. Anguilla's locally launched postal field has its own selector. Operator designations below follow the UPU register dated 5 February 2026, pp. 19–20, where listed. Each relationship is specific to the service and period cited. [UPU designated operators](https://www.upu.int/getmedia/6ce17858-561f-44dd-9180-74445e45b21e/20260205dPRMListOfEntities_EN) · [Postal routing contract](routes.md#postal-routing)

**Crown Dependencies.**

The three March 2005 UPU sheets direct mailers to the UK address format. The UK Office for National Statistics identifies the common field as Royal Mail's postcode and explicitly includes the Channel Islands and Isle of Man in its August 2022 population. The local operators administer delivery and address records. The ordinary outward district and inward digit plus two letters follow gb.postcode. Parsing preserves letters and digits as uppercase compact text and separated presentation inserts one space before the inward code. The existing GB Faker generates the M area. It supplies no island-specific generation or allocation check. [ONS postal geography](https://www.ons.gov.uk/methodology/geography/ukgeographies/postalgeography) · [GB grammar, exceptions and Faker](gb.md#gb-postcode-provenance)

**GG — Guernsey**

Guernsey Post. Its UPU sheet labels `GY1 1AA` “POSTCODE” and instructs “See United Kingdom of Great Britain and Northern Ireland.” `gb.postcode` on postal addresses in the Bailiwick. The parser accepts the example as `GY11AA`. It cannot identify a delivery point or decide which GY district serves it. [Guernsey sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/ggyEn.pdf)

**IM — Isle of Man**

Isle of Man Post Office. The UPU sheet uses the UK format and gives `IM99 1PS` and `IM2 1AA`. The latter is still the Post Office headquarters address. `gb.postcode` accepts both district widths. Mailing to the island and local delivery use the shared field. An IM prefix alone cannot establish an address or its allocation. [Isle of Man sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/imnEn.pdf) · [Isle of Man Post Office](https://www.iompost.com/help-support)

**JE — Jersey**

Jersey Post International Ltd. The UPU sheet uses the UK format and prints `JE1 1AA`. Jersey Post's finder uses this same value. `gb.postcode` accepts `JE11AA` and restores the mailing space. The local address finder provides the separate address check. [Jersey sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/jeyEn.pdf) · [Jersey Post address finder](https://www.jerseypost.com/tools/address-finder/)

**Destination codes and independent field.**

For FK, GS, IO, PN and each SH island, the individual UPU sheets published in August 2005 identify a single postcode and name Royal Mail's Address Management Unit as contact. The four letters plus `1ZZ` are fixed per destination. The 2026 world survey retains the codes, with the Falklands transcription discrepancy below. TC's 2025 profile identifies its own post office and the same machine-routing purpose. Publishing the exact mailing text serves these routes without creating territory-specific selectors or Fakers. Ordinary GB syntax rejects all the four-letter outward groups. [UPU worldwide single-code table, p. 3](https://www.upu.int/getmedia/d3a74ae8-f1f2-4c1a-ac1d-e2ef7e992159/General-Addressing-Issues)

**AI — Anguilla**

Anguilla Postal Service, General Post Office. Its Postmaster General launched the postal code on 9 October 2007. The 2017 UPU sheet identifies `AI-2640` as its sole value. Independent `ai.postcode`, compact `AI2640`, fixed native Faker. Local operator adoption, address-field specification and actual government uses qualify this public postal field. The routing function ends at the island. [Anguillan postcode](ai.md#ai-postcode-provenance)

**FK — Falkland Islands**

Falkland Islands Post Office, with the local postal service managed under contract by Falklands Postal Service Ltd from 2014. The individual sheet specifies `FIQQ 1ZZ` on the last domestic or penultimate international line. Fixed destination code. The world survey prints `F1QQ 1ZZ` with a numeral. The local government's operational address agrees with the letter **I** in the destination sheet. The discrepancy supplies no evidence of a historical variant. [UPU Falklands](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/flkEn.pdf) · [Falkland Islands Government address](https://www.gov.fk/contact-us/) · [Government postal service arrangements](https://www.falklands.gov.fk/postal-services/)

**GI — Gibraltar**

Royal Gibraltar Post Office. The January 2013 UPU sheet designates `GX11 1AA` the “generic postcode for Gibraltar” while a domestic system was under development. It permits `E/V` on local mail in place of postcode and country. Generic destination code. Parliament distinguished it from the proposed individual postcodes in 2019. The operator gives the same code at two postal premises. GB parsing accepts the spelling, which establishes no shared allocation or GI selector. [UPU Gibraltar](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/gibEn.pdf) · [Gibraltar Parliament, 13 June 2019, p. 17](https://www.parliament.gi/uploads/contents/hansard/hansard_2019/thursday_13_june_2019_afternoon_session.pdf) · [Royal Gibraltar Post Office](https://post.gi/contact/)

**GS — South Georgia and the South Sandwich Islands**

The territorial government operates postal counters at King Edward Point and Grytviken. The UPU specifies the single destination postcode `SIQQ 1ZZ` for domestic and international address lines. Fixed destination code, including the South Georgia specimen. A territory-wide label does not prove delivery to individual South Sandwich islands. [UPU South Georgia and South Sandwich Islands](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/sgsEn.pdf) · [Government postal operations, 2026–27](https://gov.gs/wp-content/uploads/2026/05/GSGSSI-Post-Office-Application-and-Information-Pack-2026-2027.pdf)

**IO — British Indian Ocean Territory**

The UPU profile gives `BBND 1ZZ` for machine routing and online shopping. The worldwide table also lists Diego Garcia under this value. The BIOT Post Office describes dispatch from Diego Garcia. Fixed destination code. BFPO lists a separate service number 485 and postcode `BF1 4TG` for its Diego Garcia route. Neither route establishes a public local address allocation. The UPU's 2021 stamp decision concerns postage-stamp recognition. [UPU IO](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/iotEn.pdf) · [BIOT Post Office](https://www.biot.gov.io/stamps-and-coins/) · [BFPO directory](https://www.gov.uk/bfpo/find-a-bfpo-number) · [UPU decision](https://www.upu.int/en/press-release/2021/press-release-upu-adopts-un-resolution-on-chagos-archipelago)

**PN — Pitcairn Islands**

Pitcairn Islands General Post Office, Pitcairn Island Public Service. The UPU identifies `PCRN 1ZZ` for Pitcairn, Henderson, Ducie and Oeno and explains its use for machine sorting and online orders. Fixed destination code, with no evidence of individual island, district or address allocations. [UPU Pitcairn](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/pcnEn.pdf)

**SH — Saint Helena, Ascension and Tristan da Cunha**

Three administrations and codes. St Helena Post and Customer Services Centre Post Office uses `STHL 1ZZ`, Ascension Island Government Post Office uses `ASCN 1ZZ`, and the Tristan da Cunha Post Office and Philatelic Bureau uses `TDCU 1ZZ`. Three fixed destination codes in one ISO inventory record. Use the island-specific sheets. Saint Helena's July 2003 dependencies cross-reference precedes the individual August 2005 profiles. A single SH-wide value would misroute the other two islands. [Saint Helena](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/shnEn.pdf) · [Ascension](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/ascEn.pdf) · [Tristan da Cunha](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/taaEn.pdf)

**TC — Turks and Caicos Islands**

General Post Office. The October 2025 UPU sheet identifies a “Single postcode for the whole territory”, `TKCA 1ZZ`, to improve machine sorting and support online orders. Its George Brown Post Office contact prints `TKCA1ZZ`. Fixed destination code. The layout specifies a space before the final three characters. Both spellings designate the same destination. The sheet gives no independently allocated local postal districts or evidence of a separately launched domestic address field. [UPU Turks and Caicos Islands](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/tcaEn.pdf)

<a id="french-and-monaco-postal-routes"></a>

## French overseas and Monaco postal routes

Twelve destinations use the five-digit field covered by `fr.code_postal`. La Poste’s official database identifies the field as “Le code postal de la commune” and covers metropolitan France, the overseas departments, overseas collectivities and Monaco. Its downloadable table separates `code_postal` from `code_commune_insee` and the routing locality. In the press routing specification, RG 3-5 and 3-9 identify the overseas and Monaco branches and RG 3-10 states “Les [CP] sont directement extraits de l'adresse sans modification.” The territorial services below use those same codes for local delivery. The thirteenth destination, TF, has separate instructions for forwarding mail. [Database description](https://www.data.gouv.fr/dataservices/base-officielle-des-codes-postaux) · [La Poste commune and postcode rows](https://data.laposte.fr/data-fair/api/v1/datasets/laposte-hexasmal/metadata-attachments/base-officielle-codes-postaux.csv) · [Routing specification, vol. 3, pp. 12–13](https://lastation.laposte.fr/sites/p8_u1/files/2024-07/SP8855-Volume%203_V1.13%20-%20Routage%20Logique.pdf) · [UPU operator listing](https://www.upu.int/en/postal-solutions/programmes-services/addressing-solutions?cid=121&csid=20)

For every shared-field row, the structural check is five ASCII digits. Raw, canonical and separated presentations preserve all five positions. Localities, CEDEX labels, box numbers and the international destination line belong to the address. The existing French Faker generates the full lexical domain, including leading zeros. It supplies no territorial allocation or delivery guarantee. Callers select the French ID explicitly. The UPU’s France sheet also distinguishes the overseas destination line from the postal field. [UPU France](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/fraEn.pdf) · [French code postal](fr.md#fr-code-postal-provenance) · [Postal routing](routes.md#postal-routing)

**BL — Saint Barthélemy**

La Poste, code postal. `97133` is the code for Saint Barthélemy in the press schedule and the commune database. Colissimo additionally accepts specified `970` ranges. The database identifies `97701` separately as the commune code. [La Poste press annex, pp. 22–23][source-1] · [Colissimo destination ranges][source-2].

**GF — French Guiana**

La Poste, code postal. The August 2011 sheet places `97300` before Cayenne and refers addressing to France. The current operator directory lists the same value. [UPU French Guiana](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/gufEn.pdf)

**GP — Guadeloupe**

La Poste, code postal. `97100` Basse-Terre. The 2011 sheet includes Saint Martin and Saint Barthélemy in its regional coverage. Colissimo distinguishes all three destinations for service routing. [UPU Guadeloupe](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/glpEn.pdf) · [Colissimo][source-2].

**MC — Monaco**

La Poste Monaco, French-administered postcode. The 1963 convention applies French postal rules. The May 2004 sheet says “The postal service is managed by France.” It gives `98000` for ordinary delivery, with suffixes 01–99 for special delivery, including `98020` MONACO CEDEX. The locality and destination lines may both read MONACO. [Franco-Monegasque convention](https://legimonaco.mc/tai/convention/1963/05-18-tai1l000736/) · [UPU Monaco](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/MCOEn.pdf)

**MF — Saint Martin**

La Poste, code postal. La Poste records `97150` for the French-side locality and `97801` in the separate INSEE field. The press schedule names `97150`. Colissimo also accepts specified `970` ranges and `97149`. This review covers the MF service. [La Poste press annex][source-1] · [Colissimo][source-2].

**MQ — Martinique**

La Poste, code postal. `97220` La Trinité. The August 2011 sheet identifies the department and delivery-area digits within the French field. [UPU Martinique](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/mtqEn.pdf)

**NC — New Caledonia**

OPT-NC, delivery-office code postal. The September 2013 sheet specifies five digits with territory digit 8 in the French overseas system. OPT-NC’s May 2025 directory distinguishes street delivery in Nouméa (`98800`), post-office boxes (`98874` for specified Pont des Français boxes) and CEDEX. Both ordinary examples also appear in the French database. [UPU New Caledonia](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/nclEn.pdf) · [OPT-NC directory](https://www.opt.nc/sites/serviciel/files/media/file/Codes%20postaux%20NC%20%28MAJ%2019%20Mai%202025%29_0.pdf)

**PF — French Polynesia**

Fare Rata, delivery-office code postal. The operator requires “le code postal du bureau de poste distributeur” for box delivery. The 2011 sheet locates the field in the French overseas system, with territory digit 7 and a fourth digit for an island group. `98709` Mahina also appears in La Poste’s directory and press annex. Local delivery, box choice and the island line remain operator-specific. This disposition covers PF. [Fare Rata](https://www.farerata.pf/fr/p/particulier/en-polynesie-et-a-linternational) · [UPU French Polynesia](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/pyfEn.pdf)

**PM — Saint Pierre and Miquelon**

La Poste, code postal. The 2011 sheet explicitly labels `97500` before Miquelon. The French database uses it for both Saint-Pierre and Miquelon-Langlade. A shared locality code suffices for these entries. [UPU Saint Pierre and Miquelon](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/spmEn.pdf)

**RE — Réunion**

La Poste, code postal. The 2011 sheet gives `97400` Saint-Denis and identifies 4, 7 and 8 as territorial third digits. Colissimo includes a `978` range. A `974`-only rule would discard documented services. [UPU Réunion](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/reuEn.pdf) · [Colissimo][source-2].

**TF — French Southern Territories**

TAAF district postal managers and La Poste, forwarding instructions. **Mailing instruction only.** The 2011 territorial sheet describes habitation and gives no postcode rule. The 2024 dispatch calendar sends Kerguelen and Crozet via `97408` Saint-Denis and Tromelin via `97410` Saint-Pierre. The 2026 UPU single-code table also lists `95724` for Terre-Adélie. TAAF’s June 2026 return-letter instructions give `97420` Le Port for several island routes, `97721` Le Port CEDEX for Kerguelen, and `95724` Roissy CDG CEDEX for Terre-Adélie. Those are French forwarding addresses with a district or island instruction. An independently allocated TF locality field is unestablished. No TF selector or Faker. [UPU territorial sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/atfEn.pdf) · [TAAF 2024 calendar](https://taaf.fr/content/uploads/2024/09/CALENDRIER-2024_DES-DEPECHES-POSTALES-AUSTRALES-1.pdf) · [UPU world table](https://www.upu.int/getmedia/d3a74ae8-f1f2-4c1a-ac1d-e2ef7e992159/General-Addressing-Issues) · [TAAF return mail](https://taaf.fr/espace-philatelie/recevoir-un-courrier-des-taaf/)

**WF — Wallis and Futuna**

Service des postes et des télécommunications, code postal. The territorial service says “Le code postal est obligatoire”. The 2011 UPU sheet places territory digit 6 in the French overseas field and gives `98600` Uvea. La Poste’s current data distinguish Alo postcode `98610` from INSEE `98611`, and Sigave postcode `98620` from INSEE `98612`. The 2024 press-rate annex labels the latter INSEE values as postcodes. Address-to-locality lookup would require a service-specific source. [Territorial postal service](https://www.spt.wf/postales/500-DSY.html) · [UPU Wallis and Futuna](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/wlfEn.pdf) · [La Poste press annex][source-1].

**YT — Mayotte**

La Poste, code postal. The 2011 sheet gives `97600` Mamoudzou and describes both the overseas territory digit and delivery-area digits. La Poste operates its Dembeni office at `97660`. [UPU Mayotte](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/mytEn.pdf) · [La Poste Dembeni](https://localiser.laposte.fr/mayotte/dembeni)

<a id="nordic-and-european-postal-routes"></a>

## Nordic and neighbouring European postal routes

Six destinations use routing fields already represented in the Registry. Their canonical selectors remain scoped to their existing countries. Each selector's native Faker generates within its own documented domain and makes no territorial allocation claim. The Faroese field has an independent allocation system and a separate selector.

**AX — Åland Islands**

Åland Post lists a domestic **Postnummer** column, including 22100 Mariehamn and 22111 for postboxes at Sviby. The UPU says “The Åland Islands follow the Finland postal system” and specifies five digits. International mail adds AX- before the digits. Pass the five domestic digits, including any leading zero, to `fi.postinumero`. Its ordinary home-delivery Faker subset excludes box endings. [Åland Post directory](https://www.alandpost.ax/en/private/sending/postal-code-search) · [UPU Åland, 2019](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/alaEn.pdf) · [Finnish contract](fi.md#fi-postinumero-provenance)

**FO — Faroe Islands**

Posta's **Postal Code** column assigns three digits to different offices, including 100 Tórshavn and 765 Svínoy. Inbound labels print FO-100. Statistics Denmark distinguishes the independent three-digit system from the former Danish 38xx allocation. The Danish four-digit selector rejects both current forms. `fo.postnummar` and its native Faker cover the independent system. [Posta directory](https://en.stamps.fo/information/post-offices-and-postmarks/) · [Statistics Denmark](https://www.dst.dk/da/TilSalg/data-til-forskning/generelt-om-data/dokumentation-af-data/hoejkvalitetsvariable/folketal/postnr) · [Faroese contract](fo.md#fo-postnummar-provenance)

**GL — Greenland**

The UPU Greenland address-format instruction is “See Denmark.” Statistics Denmark places “39XX: Grønland” in its **POSTNR** field. Tusass, the local postal operator, lists 3900 Nuuk, 3992 SIRIUS and the exceptional 2412 Julemanden. `dk.postnummer` covers the four contiguous digits. A 39-only test would exclude the last documented route. Tusass also lists settlements without a separate number. [UPU Greenland, 2003](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/grlEn.pdf) · [Statistics Denmark](https://www.dst.dk/da/TilSalg/data-til-forskning/generelt-om-data/dokumentation-af-data/hoejkvalitetsvariable/folketal/postnr) · [Tusass postnumre](https://www.tusass.gl/da/breve/postnumre/) · [Danish contract](dk.md#dk-postnummer-provenance)

**LI — Liechtenstein**

Liechtensteinische Post AG began independent operations on 1 January 2000. Swisstopo's official directory covers “all localities in Switzerland and the Principality of Liechtenstein”. The operator publishes 9490 Vaduz. The shared four-digit addressing PLZ (1000–9999) is covered by `ch.plz`. The directory's extra indexing digits belong outside the printed postcode. [Operator history](https://post.li/ueber-uns/) · [Vaduz post office](https://post.li/standort/vaduz/) · [Official directory](https://www.swisstopo.admin.ch/en/official-directory-of-towns-and-cities) · [Swiss contract](ch.md#ch-plz-provenance)

**SJ — Svalbard and Jan Mayen**

Posten Bring's Norwegian **Postnummer** register distinguishes “21 Svalbard” and “22 Jan Mayen” as administrative groupings. `no.postnummer` covers the four-digit scalar. Posten publishes 9170 Longyearbyen. The Jan Mayen station instructs private senders to use 8099 JAN MAYEN via Gardermoen. Commercial forwarding uses the mainland terminal's 2060 GARDERMOEN. These routes and customs instructions depend on the service. [Bring file specification](https://www.bring.no/tjenester/adressetjenester/postnummer/postnummertabeller-veiledning) · [Posten's Svalbard service](https://www.posten.no/en/sending/domestic/svalbard) · [Jan Mayen station instructions, 2025](https://jan.mayen.no/post-og-gods-til-og-fra-oya/) · [Norwegian contract](no.md#no-postnummer-provenance)

**SM — San Marino**

The UPU states “San Marino uses the Italian postcode system” and prescribes five digits. It lists 47890 San Marino, 47891 Dogana, 47898 Montegiardino and other CAPs per locality. Poste San Marino operates local delivery and uses 47899 Serravalle. `it.cap` preserves all five positions and accepts 0, 1, 5, 8 or 9 in the third. Selecting a locality requires an address directory. [UPU San Marino, 2010](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/smrEn.pdf) · [Government of San Marino, operator directory](https://gov.sm/pub1/GovSM/Amministrazione-Trasparente/Organizzazione-dell-Amministrazione/Enti-Autonomi.html) · [Italian contract](it.md#it-cap-provenance)

**VA — Vatican City**

The UPU names the five-digit **Postcode** and says “The Vatican uses the same postcode system as Italy.” Vatican postal service delivery zones list 00120 under **CAP Vaticano**, including addresses served in Rome. The Holy See gives SCV-00120 as its international designation. `it.cap` accepts the five digits with both leading zeros. The routing field supplies no geographical boundary, territory check or entitlement to that delivery service. [UPU Vatican, 2005](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/vatEn.pdf) · [Vatican delivery zones, 2025](https://www.postevaticane.va/media/attachments/2025/03/05/zone-recapito-2025.pdf) · [Holy See designation](https://www.vatican.va/roman_curia/secretariat_state/documents/informazione_generale/sp_ss_scv_info-generale_en.html) · [Italian contract](it.md#it-cap-provenance)

<a id="postal-routing"></a>

## Postal routing in the registry

Postal routing is a public purpose under the authority-purpose model in Registry and detection. The UPU describes a postcode as a component used in sorting and routing mail. A country profile records which operator, field and period its rules cover. [UPU Addressing Solutions](https://www.upu.int/en/postal-solutions/programmes-services/addressing-solutions)

Each supported system has a country class with the primary kind `Kind::PostalRouting` (`postal_routing`). Use `Registry::byKind(Kind::PostalRouting)` to list them. You can resolve a type by its exact selector or fully qualified class name. Detection requires an explicit scope and ranks candidates by the checks they pass. Local terms may identify the same field in upstream libraries. The country reference records its canonical ID. An overlapping grammar, a routing dependency or a territorial spelling does not create another selector.

The parser validates the documented structural domain offline. It preserves every significant digit and letter in canonical text. The national profile defines which presentations can be parsed and which spacing, case or punctuation is normalized. String conversion and JSON return canonical text. Select the masked format for display. Country/facet filtering and ambiguous short numeric matches follow Registry and detection. A format match alone supplies zero corroboration.

Qualify each native Faker independently. A synthetic structurally valid result can coincide with an assigned code. Postal assignment, deliverability, locality and address matching require other evidence. Runtime package data excludes national and worldwide address directories and validation requires no network access.

The [postal inventory](postal-coverage.md) distinguishes national selectors from shared fields, forwarding instructions and territories with insufficient evidence.

<a id="usps-postal-routes"></a>

## USPS ZIP routing for eight destinations

**Existing-system coverage.** USPS Publication 28 Appendix B names all eight address-line abbreviations and specifies “Five–Digit ZIP Code (or ZIP+4 Code)”. DMM 608 §§2.1–2.3 separates domestic destinations from the three freely associated states whose exchanges it treats as domestic. The November 2026 table associates the ZIP, city and two-letter destination on each Pacific route. The longer variant adds a USPS sector and segment when assigned. The country or territory abbreviation is a separate field. [Publication 28, Appendix B](https://pe.usps.com/TEXT/pub28/28apb.htm) · [DMM 608](https://pe.usps.com/cpim/ftp/manuals/dmm300/608.pdf) · [DMM 602 §1.8](https://pe.usps.com/text/dmm300/602.htm)

| Destination | Local administration on the documented route | Published postcode and scope |
| --- | --- | --- |
| AS — American Samoa | USPS | Pago Pago 96799. This is the American Samoa ZIP. Independent Samoa uses a separate village postcode. |
| FM — Federated States of Micronesia | FSM Postal Service, in exchange with USPS | Pohnpei 96941, Chuuk 96942, Yap 96943, Kosrae 96944. The bilateral agreement retains FSM responsibility for its own service. |
| GU — Guam | USPS | Hagåtña 96910 and Barrigada 96913. The five digits identify the ZIP field even when customs handling differs by direction. |
| MH — Marshall Islands | Marshall Islands Postal Service Authority, in exchange with USPS | Majuro 96960 and Ebeye 96970. Military mail has its own addressing instructions. |
| MP — Northern Mariana Islands | USPS | Saipan 96950, Rota 96951 and Tinian 96952. |
| PR — Puerto Rico | USPS | San Juan 00936-9325. Both leading zeros belong to the field. Urbanization and other address lines are outside the ZIP. |
| PW — Palau | Palau Postal Service, in exchange with USPS | Ngerulmud 96939 and Koror 96940. Palau operates internal delivery. |
| VI — U.S. Virgin Islands | USPS | St Thomas 00802-6424. The British Virgin Islands use their own postcode. |

The bilateral postal provisions name the FSM and Marshall Islands operators. US Interior identifies the Republic of Palau’s local delivery service. Domestic treatment on a USPS route does not establish local rates, product availability, foreign-origin addressing or a common administration for every service. The PR and VI examples are institutional addresses in the USPS manual. [FSM–US agreement, Article VI](https://fsm-data.sprep.org/system/files/SIGNED-US-FSM-FPSA.pdf) · [RMI–US agreement, Article VI](https://www.govinfo.gov/content/pkg/GOVPUB-S-PURL-gpo248309/pdf/GOVPUB-S-PURL-gpo248309.pdf) · [US Interior on Palau](https://www.doi.gov/node/3948) · [USPS IMM Exhibit 711.62](https://pe.usps.com/IMM_Archive/NHTML/IMM_Archive_20230403/immc7_001.htm)

For each row select `us.zip_code`. It preserves five or nine ASCII digits and accepts the ZIP+4 hyphen. Its native Faker generates either width across the US structural domain. Locality, territory, suffix availability and delivery cannot be inferred from a match or generated value. Current allocations do not establish their historical start dates. ZIP began in 1963 and ZIP+4 in 1983. [United States ZIP Code and ZIP+4](us.md#us-zip-code-provenance) · [Samoa](ws.md#ws-postcode-provenance) · [British Virgin Islands](vg.md#vg-postcode-provenance)

[source-1]: https://lastation.laposte.fr/sites/p8_u1/files/2024-07/SP8855-Volume%207_V1.13%20-%20Declaration%20DRL.pdf
[source-2]: https://www.applications.colissimo.entreprise.laposte.fr/doc-colissimo/redoc-sls/en
