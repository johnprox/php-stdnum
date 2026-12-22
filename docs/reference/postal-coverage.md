# Postal coverage by territory

The tables cover 249 ISO territories and the user-assigned code XK. Use the [jurisdiction index](README.md#browse-by-jurisdiction-and-topic) for implemented selectors and examples.

[Coverage](#coverage-inventory) · [Shared systems](#shared-systems-and-territorial-coverage) · [Special cases](#special-case-dispositions) · [Open questions](#remaining-postal-evidence-and-decisions)

## Coverage inventory

The unit below is an ISO 3166-1 country or territory, plus the user-assigned code XK. The UPU Addressing Knowledge Centre’s August 2026 table has 205 named destinations. Its September 2025 table has 58 destinations where a code is not required. They overlap on Gabon and Comoros and include subdivisions, retired territorial groupings and route-specific codes. The UPU’s individual sheets and operator evidence take precedence for their stated territory, date and field. Postal use, mandatory entry and eligibility for a distinct PHP selector are separate questions. [UPU General Addressing Issues, printed pp. 1–3](https://www.upu.int/getmedia/d3a74ae8-f1f2-4c1a-ac1d-e2ef7e992159/General-Addressing-Issues) · [Designated operators and national sheets](https://www.upu.int/en/postal-solutions/programmes-services/addressing-solutions)

| Inventory disposition | Count | Countries and territories |
| --- | ---: | --- |
| Implemented postal selectors | 153 | AD AF AI AL AM AR AT AU AZ BA BB BD BE BF BG BH BM BN BR BT BY CA CD CH CL CN CO CR CU CV CY CZ DE DJ DK DO DZ EC EE EG ES ET FI FO FR GB GE GH GR GT GW GY HN HR HT HU ID IE IL IN IQ IR IS IT JO JP KE KG KH KI KM KN KR KW KY KZ LA LB LC LK LR LS LT LU LV MA MD ME MG MK MM MN MS MT MU MV MW MX MY MZ NA NE NG NI NL NO NP NR NU NZ OM PE PG PH PK PL PS PT PY RO RS RU SA SD SE SG SI SK SN SV SZ TH TJ TL TM TN TR TT TV TW TZ UA UG US UY UZ VC VE VG VN WS XK ZA |
| Insufficient evidence, earlier national field or period | 3 | GN PA ZM |
| Insufficient evidence, special-case evidence or deployment | 3 | CG GA SO |
| Covered by an existing system, documented operator route | 2 | EH UM |
| Shared postal field, use an existing selector | 33 | AS AX BL CC CX FM GF GG GL GP GU HM IM JE LI MC MF MH MP MQ NC NF PF PM PR PW RE SJ SM VA VI WF YT |
| Destination codes or forwarding instructions | 10 | AQ BV FK GI GS IO PN SH TC TF |
| No domestic postcode in documented scope | 6 | AW BS CW HK JM MO |
| No UPU mailing requirement, domestic postcode unresolved | 26 | AG AO BO BZ CF CI CK DM ER GD GM GQ KP LY ML QA SL SR SS ST SX TD TG TK YE ZW |
| Proposed system or incomplete deployment evidence | 13 | BI BJ BQ BW CM FJ MR RW SB SC SY TO VU |
| Regional addressing, postal routing domain unqualified | 1 | AE |

The 250 records include **153 jurisdictions with their own postal selector and native Faker** and **35 using existing selectors** (33 shared fields and the bounded EH and UM routes). Ten have destination or forwarding instructions. Six have scoped absence evidence. Six national fields remain source-blocked, 26 domestic questions remain open under the UPU mailing classification, 13 have proposed or incompletely evidenced deployments and AE has regional addressing evidence. Each jurisdiction has one primary disposition. The detailed rows record secondary routes and historical findings under the same primary jurisdiction. [Special-case dispositions](#special-case-dispositions)

### Territorial and period boundaries

- **Overseas routing.** The table includes Hawaii and Rhode Island under US, Diego Garcia within IO, three parts of SH and Antarctic claims and dependencies. The former Netherlands Antilles group overlaps the individual territories. A French Polynesian sheet also covers Clipperton and gives a five-digit code. The territorial decisions below identify the applicable field and the scope of each service. A shared width alone proves no identity. [French Polynesia sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/pyfEn.pdf) · [USPS addressing standards](https://pe.usps.com/text/pub28/welcome.htm)
- **Optional and route-specific use.** Ireland’s operator describes Eircode use as optional. HK and MO have no domestic postal code. The UPU’s mainland-China routing values apply only in that direction. An online form placeholder supplies no evidence of a domestic field. [Eircode](https://www.eircode.ie/faqs) · [Hongkong Post](https://www.hongkongpost.hk/en/about_us/tips/postcode/index.html) · [Macao Post, question 17](https://www.ctt.gov.mo/MacauPost/Contents/faq.aspx?lang=en-US)
- **Domestic and expedition routes.** The Bahamas uses post-office routing, Kingston retains local sectors, and Australia and the US operate station-specific Antarctic routes. The special-case rows identify the country, operator, date and direction of each claim. Samoa’s WS-prefixed national field remains distinct from American Samoa’s US ZIP route. [Special-case dispositions](#special-case-dispositions) · [Samoa Post](ws.md#ws-postcode-provenance)

### Shared systems and territorial coverage

The table covers four independent postal fields, 33 uses of existing selectors and eight destination-code or mailing-instruction records. One of the four independent fields has an explicit service boundary. Every mapping requires the existing canonical selector. Its Faker generates within that selector’s own domain. The source decisions give a separate row or section for every destination, with operators, examples, significant characters and routing limits.

| Group | Existing field and explicit selector | Independent fields | Destination instructions |
| --- | --- | --- | --- |
| [USPS and associated administrations](routes.md#usps-postal-routes) | AS FM GU MH MP PR PW VI → `us.zip_code` | — | — |
| [French and Monaco mail routes](routes.md#french-and-monaco-postal-routes) | BL GF GP MC MF MQ NC PF PM RE WF YT → `fr.code_postal` | — | TF — district and service determine the French forwarding address |
| [Crown Dependencies and overseas routes](routes.md#uk-related-postal-routes) | GG IM JE → `gb.postcode` | AI → `ai.postcode`, AI-2640 in print | FK GI GS IO PN SH TC — SH has three island values |
| [Nordic and European neighbours](routes.md#nordic-and-european-postal-routes) | AX → `fi.postinumero`, GL → `dk.postnummer`, LI → `ch.plz`, SJ → `no.postnummer`, SM VA → `it.cap` | FO → `fo.postnummar`, three domestic digits | — |
| [Australian external services](routes.md#australian-external-postal-routes) | CC CX HM NF → `au.postcode`; HM coverage is the listed 7151 routing allocation | — | — |
| Other Pacific identities | — | NR → `nr.postcode`, ordinary mailing only. NU → `nu.postcode`, all published address types | — |

The Faroese native Faker draws from 100 through 999. Anguilla, Nauru and Niue each have one possible generated value in the qualified profile. Nauru Post separately documented NRU70 for Business Supply. Including that value on ordinary parcel addresses would cross the service boundary. [Anguilla](ai.md#ai-postcode-provenance) · [Faroe Islands](fo.md#fo-postnummar-provenance) · [Nauru](nr.md#nr-postcode-provenance) · [Niue](nu.md#nu-postcode-provenance)

### Special-case dispositions

**UPU only** means the international mailing guidance omits a postcode requirement and the domestic question remains open. **Proposal / transition** preserves the date and scope of the announcement, pilot or reservation. Each implemented selector has a native structural Faker. An existing selector retains its general Faker, which makes no territory-specific allocation promise. A dash marks a jurisdiction without a qualified public selector or native Faker. Source-reported regional and proposed forms appear in the evidence column. [UPU international mailing guidance](https://www.upu.int/getmedia/d3a74ae8-f1f2-4c1a-ac1d-e2ef7e992159/General-Addressing-Issues)

#### Conflicting, regional and transitional evidence

- **BF — Burkina Faso** (operational field). Use `bf.code_postal`. Five contiguous ASCII digits. La Poste’s lookup and the UPU identify the office/locality field, including 10000 and 91001, separately from the box. The native Faker draws 10000–10099. No province membership lookup. [La Poste BF](https://laposte.bf/code-postal/) · [UPU Burkina Faso](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/bfaEn.pdf) · [Burkinabè postal code](bf.md#bf-code-postal-provenance)

- **GA — Gabon** (insufficient evidence). The July 2002 UPU sheet places the postcode before Tchibanga or Libreville and the delivery office after it. It labels the box separately. The aggregate format is 99, the 2025 mailing list requires no postcode and the 2026.1 database supplies locality names only. The official publications directorate uses BP 798. Reopen on a dated operator allocation or independently addressed mail identifying the postcode and edition. [Country sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/gabEn.pdf) · [UPU formats and mailing requirements](https://www.upu.int/getmedia/d3a74ae8-f1f2-4c1a-ac1d-e2ef7e992159/General-Addressing-Issues) · [Official publications directorate](https://journal-officiel.ga/contact)

- **KM — Comoros** (operational field). Use `km.code_postal`. Five contiguous ASCII digits, 99 followed by an island digit 0–6 and two locality digits. The ministry lists 99347. The August 2026 postal notice confirms implementation. The native Faker covers 99000–99699, including reserved institutional ranges. Assignment and office rollout remain unchecked. [Ministry postal directory](https://mptent.technopole-km.com/tutelles?slug=la-poste-comores) · [Jersey Post network notice](https://p.jpgl.com/) · [Comorian postal code](km.md#km-code-postal-provenance)

- **SO — Somalia** (insufficient evidence). The 2004 UPU sheet gives JH 09010 and AD for Awdal. The 2014 government announcement uses AW. Following the 2025 revival, Somali Post directs incoming parcels to the Mogadishu General Post Office for collection. Pickup codes identify handovers. Reopen on a dated operating table and routed example resolving Awdal, the suffix, presentation and service area. [UPU country sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/somEn.pdf) · [2014 government announcement](https://somalitalk.com/2014/10/12/weekly-press-conference-on-the-progress-of-the-government/) · [Operator receiving instructions](https://www.posta.so/services/receiving) · [Pickup service](https://www.posta.so/help)

- **TV — Tuvalu** (operational field). Use `tv.postcode`. TUV followed immediately by three ASCII digits. ASCII case normalizes to uppercase and locality zeros are significant. TUV150 is the Postal Division’s address. UPU 2026.1 documents 55 locality records. The native Faker draws TUV100–TUV199. [UPU Tuvalu](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/tuvEn.pdf) · [UPU database notes](https://www.upu.int/getmedia/65700349-c819-4401-a04b-a3bad4b221bb/updatedDocumentsPostCodeEn) · [Tuvaluan postcode](tv.md#tv-postcode-provenance)

- **AE — United Arab Emirates** (regional). Abu Dhabi DMT’s Onwani postal-area example is 23251. No operator rule qualifies a complete regional sorting grammar. Emirates Post accepts box or physical-address information. Dubai’s Makani identifies building entrances. [Abu Dhabi DMT](https://pages.dmt.gov.ae/en/onwani) · [Postal-area layer](https://onwani.abudhabi.ae/arcgis/rest/services/Onwani/UDM_AddressingLayers/MapServer/7) · [Emirates Post](https://www.emiratespost.ae/faq) · [Dubai Municipality](https://www.dm.gov.ae/open-data2/open-data-for-makani/)

- **BQ — Caribbean Netherlands** (proposal / transition). The 2025 PostNL covenant reserves 0000AA–0999ZZ for Bonaire, Sint Eustatius and Saba. The government expected a register no earlier than late 2026. Published instructions still direct senders to use the island name and say there are no postcodes. No island allocation or Dutch selector alias qualified. [Official covenant, art. 2a](https://zoek.officielebekendmakingen.nl/stcrt-2025-13802.html) · [Government rollout](https://www.nldigitalgovernment.nl/overview/government-wide-service-delivery/dossierpostcontext/caribbean-netherlands-set-to-receive-postal-codes/) · [Government mailing instructions](https://english.rijksdienstcn.com/economy--climate/postal-service)

#### Africa

- **AO — Angola** (upu only). The Luanda specimen uses a street address. BP 1327 identifies the operations directorate’s mailbox. [UPU / Correios de Angola](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/agoEn.pdf)

- **BI — Burundi** (proposal / transition). Programme 4 calls for a postal-coding policy. The November 2025 mailing guide still shows boxes, communes and provinces. Deployment and postal syntax remain unverified. [Ministry sector strategy](https://mincotim.gov.bi/wp-content/uploads/2023/09/Strategie-Sectorielle-du-Ministere.pdf) · [UPU / Régie nationale des postes](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/bdiEn.pdf)

- **BJ — Benin** (proposal / transition). ARCEP reported a draft strategy in 2015. The November 2025 guide identifies the two digits before BP in four cities as the delivery office, followed by the box number. National deployment remains unestablished. [ARCEP §2.3.4](https://arcep.bj/wp-content/uploads/2018/12/RAPPORT-2015-version-finale.pdf) · [UPU / La Poste du Bénin](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/BENEn.pdf)

- **BW — Botswana** (proposal / transition). BotswanaPost proposed a national system and piloted home delivery in two Gaborone areas in 2016. The pilot supplies neither an assigned postcode specimen nor a nationwide grammar. [Government pilot notice](https://dailynews.gov.bw/news-detail/25976) · [BotswanaPost](https://botswanapost.post/sites/default/files/downloads/botswana_post_newsletter09_edited.pdf)

- **CF — Central African Republic** (upu only). The March 2022 Bangui specimen labels the numeric field as a P.O. box. The regulator’s authorisation guidance identifies the postal service. [UPU country guide](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/cafEn.pdf) · [ARCEP](https://arcep.cf/page.php?slug=postes)

- **CG — Republic of the Congo** (insufficient evidence). Decree 2025-317 of 23 July 2025, arts. 5–16, distinguishes delivery and service fields. The inspected signed copy ends before the zoning and commune annexes. ARPCE’s 15 October 2026 WapiYo presentation describes digital addressing. An operational, independently witnessed SOPECO postcode, its service and presentation still require an annex or operator routing instruction and effective date. [Signed decree, reproduced](https://ekolo242.cg/wp-content/uploads/2026/05/decret-n%C2%B0-2025-317-du-23-juillet-2025-portant-codification-postale-en-Republique-du-Congo.pdf) · [ARPCE presentation](https://www.arpce.cg/actualites/communications-electroniques-et-economie-numerique-larpce-presente-son-livre-blanc-et-restitue-le-projet-dadressage-postal-numerique)

- **CI — Côte d’Ivoire** (upu only). The 2004 guide labels 06 and 17 as delivery offices in box addresses. Its experimental home-delivery example 104 adds 1 to office 04. These service identifiers supply no national postcode grammar. [UPU / La Poste de Côte d’Ivoire](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/civFr.pdf)

- **CM — Cameroon** (proposal / transition). In October 2024 the ministry described plans to assign postal codes. BP 6000 in the Yaoundé example is a box. No operational postcode specimen qualified. [MINPOSTEL](https://www.minpostel.gov.cm/index.php/fr/actualites/498-world-post-day-2024) · [UPU Cameroon](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/cmrEn.pdf)

- **ER — Eritrea** (upu only). The July 2002 guide distinguishes an Asmara street address from the Eritrean Postal Service’s box 229. [UPU / Eritrean Postal Service](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/eriEn.pdf)

- **GM — The Gambia** (upu only). The 2023 policy identifies a Google Plus Codes property-location pilot in Banjul, Kanifing and Kombo North. The postal guide gives a Banjul street address. [National Digital Addressing Policy](https://policies.gov.gm/d/283c9ca7-80d2-11ef-b086-029254d29bb1) · [UPU Gambia](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/gmbEn.pdf)

- **GQ — Equatorial Guinea** (upu only). The 2023 operator guide lists premises and administrative locality for street addresses and labels Apartado postal 36 as a box. [UPU / GECOTEL](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/gnqEn.pdf) · [GECOTEL](https://www.gecotel.post/contacto.php)

- **LY — Libya** (upu only). Libya Post’s 2021 launch anticipated future postal codes. By June 2026 the documented national address identified buildings. No distinct operational sorting field or issued postcode qualified. [2021 launch](https://lana.gov.ly/post.php?id=189309&lang=ar) · [June 2025 project description](https://lana.gov.ly/post.php?id=334874&lang=ar) · [2026 government directions](https://lana.gov.ly/post.php?id=359420&lang=ar)

- **ML — Mali** (upu only). The postal guide separates street, door and neighbourhood numbers. The tax authority’s NINACAD-ADRESSE project geolocates sites for municipal management. [UPU Mali](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/mliEn.pdf) · [Direction générale des impôts](https://www.dgi.gouv.ml/du-ninacad-adresse-bientot-disponible-au-mali/)

- **MR — Mauritania** (proposal / transition). The March 2025 tender assigns MAURIPOST a proposed zoning system with 218 initial zones. It distinguishes the geocode. A September 2026 consultation supplies no operational postal specimen. [Ministry tender §1.2](https://mtnima.gov.mr/wp-content/uploads/2025/03/DSI-adressage-20250310.pdf) · [Government consultation](https://ami.mr/fr/archives/303362)

- **RW — Rwanda** (proposal / transition). The 2023 strategy anticipates introducing postal codes. iPosita’s grid locator and Irembo’s electronic mailbox identify delivery locations and box accounts. No deployed postal grammar qualified. [UNCTAD strategy](https://unctad.org/system/files/official-document/dtlecdc2023d4_en.pdf) · [iPosita director](https://www.newtimes.co.rw/article/183998/News/iposita-to-use-codified-addressing-system-to-ease-delivery-of-parcels/amp) · [Irembo](https://support.new.irembo.gov.rw/en/support/solutions/articles/47001267113-how-to-register-for-an-e-p-o-box-)

- **SC — Seychelles** (proposal / transition). Cabinet approved a national addressing bill in principle on 26 August 2026. The regulator describes the proposed postcode system. Existing mailing examples use premises or lot numbers and locality. [Postal regulator](https://seychellespostalregulator.com/pages/national-addressing-system) · [Cabinet](https://www.statehouse.gov.sc/news/7211/cabinet-business-wednesday-26th-august-2026) · [UPU Seychelles](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/sycEn.pdf)

- **SL — Sierra Leone** (upu only). SALPOST’s Freetown specimen uses a street and locality. The national digital strategy proposes digital addressing for parcels without specifying a separate postcode. [UPU / SALPOST](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/SLEEn.pdf) · [Government digital strategy](https://mocti.gov.sl/wp-content/uploads/2024/12/Sierra-Leone-National-Digital-Development-Strategy-TRE-v22-3-2023.pdf)

- **SS — South Sudan** (upu only). The January 2013 sheet gives the postal ministry’s box 33 in Juba. Its number identifies a receptacle. [UPU South Sudan](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/ssdEn.pdf)

- **ST — São Tomé and Príncipe** (upu only). The UPU uses the locality Ribeira Afonso. AGER identifies the regulated postal service. Neither source specifies a domestic postcode. [UPU São Tomé and Príncipe](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/stpEn.pdf) · [AGER](https://www.ager.st/index.php/pt/cor)

- **TD — Chad** (upu only). The N’Djamena example uses BP 4148, a mailbox. The ministry identifies the designated operator. Evidence for the ToumaiPost property locator does not establish adoption as a postal routing field. [UPU Chad](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/tcdEn.pdf) · [Ministry of Posts](https://mten.gouv.td/organisme/poste-stpe/)

- **TG — Togo** (upu only). The ministry describes three-word addresses for 3 m × 3 m grid squares. La Poste separately offers numbered boxes. Neither field identifies a national postal routing area. [Ministry digital programme](https://numerique.gouv.tg/wp-content/uploads/files/2018/12%20-%20D%C3%A9cembre/L-economie-numerique-en-marche-au-Togo.pdf) · [Government box service](https://service-public.gouv.tg/boite-postale)

- **ZW — Zimbabwe** (upu only). UPU distinguishes a box from a Harare street/suburb. UNCTAD’s 2025 assessment reports limited uptake of the 2020 street-naming reform. It supplies no postcode rollout. [UPU Zimbabwe](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/zweEn.pdf) · [UNCTAD assessment](https://unctad.org/system/files/official-document/dtlecde2025d2_en.pdf)

#### Americas and Caribbean

- **AG — Antigua and Barbuda** (upu only). The UPU names the St John’s General Post Office. Parcelforce delivers its inbound parcels to postal premises without a postcode. Wider domestic use is unestablished. [UPU Antigua and Barbuda](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/atgEn.pdf) · [Parcelforce](https://www.parcelforce.com/worldwide-directory/antigua-barbuda)

- **AW — Aruba** (scoped absence). Post Aruba explicitly confirms that Aruba has no postal code. Its rented boxes identify individual recipients. [Post Aruba FAQ](https://www.postaruba.com/help-support)

- **BO — Bolivia** (upu only). The February 2026 sheet gives separate urban, rural and box examples. Street numbers, rural directions and casilla postal 3515 each have a stated purpose. [UPU / Correos de Bolivia](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/bolEn.pdf)

- **BZ — Belize** (upu only). The May 2021 national sheet places area and city on one line. The numeric premise component is an apartment number. [UPU / Belize Postal Service](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/blzEn.pdf) · [Domestic mail guidance](https://www.belizepostalservice.gov.bz/regular-mail)

- **CW — Curaçao** (scoped absence). The Ministry of Finance’s 2019 FATCA/CRS address specification explicitly says Curaçao uses no postcodes and directs institutions to leave the domestic field blank. This evidence applies to Curaçao. [Ministry of Finance, p. 38](https://minfin.cw/wp-content/uploads/2019/12/Handleiding-FATCA-CRS-versie-3.2-11122019.pdf) · [Postal regulator](https://rac.cw/sectors/post/postal-company/)

- **DM — Dominica** (upu only). The UPU’s July 2002 example and General Post Office address use street and locality in Roseau. This is the Commonwealth of Dominica. [UPU Dominica](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/dmaEn.pdf)

- **GD — Grenada** (upu only). The October 2026 guide identifies village, municipality, island and optional geographic suffix “West Indies”. The numeric box identifies a receptacle. [UPU / Grenada Postal Corporation](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/grdEn.pdf) · [Postal offices](https://grenadapostal.com/find-post-office/)

- **SR — Suriname** (upu only). SURPOST’s UPU example gives a street and number, neighbourhood and Paramaribo. The accompanying district list supplies no postal grammar. [UPU / SURPOST](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/surEn.pdf)

- **SX — Sint Maarten** (upu only). The UPU identifies Postal Services Sint Maarten as the designated operator. SXM names a database subdivision of the former Netherlands Antilles. The French Saint-Martin and BQ routes are separate. [UPU Sint Maarten](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/sxmEn.pdf)

#### Asia

- **KP — North Korea** (upu only). UN country offices address mail by post box or Pyongyang district. The UPU no-requirement entry is for DPR Korea. South Korea’s five-digit field has a different issuing authority. [UN DPR Korea](https://dprk.un.org/en/contact-us)

- **QA — Qatar** (upu only). Qatar Post’s S42 standard classifies an Anwani zone as a district and a box number as a delivery-service identifier. Its home-delivery instructions use the zone, street and building. [Qatar Post](https://www.qatarpost.qa/Home/PostalStandards) · [S42 specification](https://www.qatarpost.qa/qp/docs/SAFD.PDF)

- **SY — Syria** (proposal / transition). The September 2004 guide describes a system under development. Its example 0100 DAMASCUS supplies no operational grammar. The ministry’s March 2026 modernisation announcement leaves deployment open. [UPU / Syrian Post](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/syrEn.pdf) · [SANA ministry statement](https://sana.sy/locals/2426926/)

- **YE — Yemen** (upu only). The postal authority’s Sana’a example uses B.P. 1993 for a mailbox and separately lists geographic governorates. [UPU Yemen](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/yemEn.pdf)

#### Pacific and polar destinations

- **AQ — Antarctica** (destination instruction). Use `au.postcode`, `us.zip_code`. Australia Post lists 7151 for stations, while expedition mail goes via Kingston TAS 7050. US programme examples give McMurdo 96599-9998 and South Pole 96598-0001. The UPU lists BIQQ 1ZZ only for the British Antarctic Territory. [Australia Post](https://auspost.com.au/postcode/7151) · [Australian Antarctic Division](https://www.antarctica.gov.au/antarctic-operations/family-and-friends/introductory-package/mail-closing-dates/) · [US Antarctic Program](https://www.usap.gov/USAPgov/travelAndDeployment/documents/ParticipantGuide-MailingAddresses.pdf) · [UPU regional tokens](https://www.upu.int/getmedia/d3a74ae8-f1f2-4c1a-ac1d-e2ef7e992159/General-Addressing-Issues)

- **BV — Bouvet Island** (destination instruction). The Norwegian Polar Institute’s July 2014 reply directs expedition mail via the Institute and reports no on-island postcode. Bring’s 1 October 2026 register has no Bouvet locality. A mainland office code identifies the forwarding address only. [NPI correspondence, reproduced](https://www.abhaengige-gebiete.de/quellenverzeichnis/quellenverzeichnis-j/) · [Bring register](https://www.bring.no/en/services/address-verification-services/postcodes)

- **CK — Cook Islands** (upu only). The UPU separates island name (Rarotonga or Aitutaki) from a box number or street. The operator offers postal boxes. No NZ postcode allocation qualified. [UPU Cook Islands](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/cokEn.pdf) · [Vodafone Cook Islands postal service](https://www.vodafone.co.ck/postal)

- **FJ — Fiji** (proposal / transition). The national e-commerce strategy describes a postcode and street-address project, with a November 2025 target and reported coordination delays. GPS and locker codes are separate. A target date does not establish deployment. [Government strategy, measure 5.1.1](https://pacificecommerce.org/wp-content/uploads/2025/02/Fiji-National-E-Commerce-Strategy-2025-2029.pdf)

- **SB — Solomon Islands** (proposal / transition). The 2026–2030 development plan sets goals for completing the Honiara pilot and securing UPU acceptance. Solomon Post’s earlier three-word locations are geocodes. A national operational syntax remains unqualified. [Government development plan](https://solomons.gov.sb/wp-content/uploads/2026/03/MTDP-2026-2030-FINAL.pdf) · [Solomon Post technology partner](https://what3words.com/news/general/solomon-islands-postal-corporation)

- **TK — Tokelau** (upu only). The 2005 UPU sheet refers to New Zealand for address format and lists the three atolls. A layout reference supplies no evidence of a Tokelau assignment in the New Zealand postcode system. [UPU Tokelau](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/tklEn.pdf)

- **TO — Tonga** (proposal / transition). The 2026 home-addressing system numbers buildings by road. In August Tonga Post still sought UPU recognition of a postal code. The earlier national assessment expressly recorded no postcode at that time. [Pacific Islands Forum Secretariat / Tonga Post](https://pacificecommerce.org/tonga-post-advances-digital-transformation-through-national-addressing-and-tongapay/) · [National assessment](https://www.mted.gov.to/wp-content/uploads/2023/05/Report_v7_e-copy-3.pdf)

- **UM — US Minor Outlying Islands** (existing system). Use `us.zip_code`. USPS names Wake Atoll ZIP 96898 and lists Wake as a domestic destination. EPA gives facility ZIP+4 96898-0003. The US field accepts five digits or ZIP+4. The route of the other islands remains unestablished. [USPS bulletin](https://about.usps.com/postal-bulletin/2006/html/pb22187/pb4a-f_004.html) · [Domestic Mail Manual](https://pe.usps.com/Archive/PDF/DMMArchive20260118/608.pdf) · [EPA](https://www.epa.gov/system/files/documents/2021-07/mw0020338-usaf-wake-island-water-plant-fs-2021-07-08.pdf)

- **VU — Vanuatu** (proposal / transition). UNCTAD’s 2018 assessment records a national postcode under consideration. Vanuatu Post documents rented boxes and private mailbags. A deployed postcode or subsequent rollout remains unestablished. [UNCTAD assessment](https://enhancedif.org/system/files/uploads/vanuatudtlstict2018d5_en.pdf) · [Vanuatu Post](https://www.vanuatupost.vu/index.php/services/po-box/post-office-boxes)

#### Domestic scope and shared systems

- **BS — Bahamas** (scoped absence). The October 2025 UPU profile states the Bahamas has no postcode or home delivery. GT 2001 combines a post-office abbreviation with a box number. Poste restante is a separate option. [Bahamas Post Office / UPU](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/bhsEn.pdf)

- **HK — Hong Kong** (scoped absence). Hongkong Post confirms local delivery uses no postcode. Form-entry suggestions depend on the application. The UPU’s 999077 is for mail from mainland China. [Hongkong Post](https://www.hongkongpost.hk/en/about_us/tips/postcode/index.html) · [UPU routing table](https://www.upu.int/getmedia/d3a74ae8-f1f2-4c1a-ac1d-e2ef7e992159/General-Addressing-Issues)

- **JM — Jamaica** (scoped absence). Jamaica’s national postcode remains unestablished. Kingston uses one- and two-digit sectors, e.g. Kingston 10. The May 2021 operator profile describes nationwide introduction as under study. [Jamaica Post / UPU](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/jamEn.pdf)

- **MO — Macao** (scoped absence). CTT FAQ 17 states that Macao has not adopted a postcode. Its 000000 advice applies to mandatory website fields. The UPU’s 999078 identifies the route from mainland China only. [Macao Post and Telecommunications](https://www.ctt.gov.mo/MacauPost/Contents/faq.aspx?lang=en-US) · [UPU routing table](https://www.upu.int/getmedia/d3a74ae8-f1f2-4c1a-ac1d-e2ef7e992159/General-Addressing-Issues)

- **XK — Kosovo** (implemented). Use `xk.postcode`. Five contiguous ASCII digits under the UPU routing format. Kosovo Post supplies office examples. The native Faker samples four published offices. Address matching, allocation and deliverability remain unchecked. [Source, scope and generation](xk.md#xk-postcode-provenance)

### Remaining postal evidence and decisions

- **Unresolved national fields.** Evidence needed includes an operator grammar for PA, operative annexes and an assigned value for CG, period-specific routing assignments for GA, a regional and suffix table with a routed example for SO, current use of the radical or a documented successor for GN, and a deployed formation rule with an allocation for ZM. These six remain Insufficient evidence. See the [GN](gn.md), [PA](pa.md) and [ZM](zm.md) country references and the [CG, GA and SO records](#special-case-dispositions) for the evidence and conflicts. Reassessment is triggered by new evidence. [ET and HN](README.md#browse-by-jurisdiction-and-topic) · [GN, GW, LB, PA and ZM](README.md#browse-by-jurisdiction-and-topic) · [CG, GA and SO](#special-case-dispositions)
- **Unresolved domestic and regional fields.** The inventory lists all 26 UPU-only and 13 proposed/transition records. Reconsider an individual case when a competent authority identifies an operational routing field, date, scope and specimen. For BQ this includes the first actual island assignments. For AE it includes an operator rule tying the Onwani postal area to mail sorting. Keep the established scopes for the six absence records and ten destination instructions. [Special-case dispositions](#special-case-dispositions)
- **Partial implementations.** Outstanding profiles include the Philippine seven-character scheme, Bulgaria’s proposed property extension and Indonesia’s possible lettered system. Myanmar office-code namespaces, Kuwait’s conflicting width, exceptional Maltese formats and the Kyrgyz alphanumeric index need operator formation rules. GhanaPostGPS, the Iraqi location code, Montenegro’s PAK and the Barbados Building Identifier require independent review of their purposes and sources. Later national and territorial limitations include the historical six-digit MZ CEP, GY box-width conflict, PS/MW/TL deployment, the bounded EH operator route, NR Business Supply and local service/forwarding distinctions for TF, GI and IO. For the limits of each earlier or transitional edition, see the [country references](README.md#browse-by-jurisdiction-and-topic). · [Territorial routes](#shared-systems-and-territorial-coverage)
- **Separate digital address systems.** Other addressing systems include Dubai’s Makani entrance locator, Qatar’s Anwani premises plate, Tonga’s road-based building address, Libya’s national building address, Mali’s NINACAD-ADRESSE, Rwanda’s delivery grid, Google Plus Codes in The Gambia and three-word geocodes in Togo and Solomon Islands. These independently administered fields remain outside postal scope. [Source records](#special-case-dispositions)
