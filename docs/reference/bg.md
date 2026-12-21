# Bulgaria

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [European business and VAT relationships](../guide/european-business.md)

- [Bulgarian VAT (ДДС номер)](#bg-vat-provenance)
- [ЕГН](#bg-egn-provenance)
- [Bulgarian national пощенски код](#bg-postcode-provenance)
- [Bulgarian passport: qualified historical decimal representation](#bg-passport-provenance)
- [Bulgarian personal number of a foreigner (ЛНЧ)](#bg-pnf-provenance)

<a id="bg-vat-provenance"></a>

## Bulgarian VAT (ДДС номер)

`bg.vat` · `Stdnum\BG\Vat`

9-digit EIK or 10-digit union of EGN/LNCh/NRA checks; optional BG input prefix.

**Generation.** Nine-digit EIK only: eight drawn digits and EIK control.

### Validation rules

- Separators (whitespace, hyphen, dot, slash, comma, colon) are stripped and the value is upper-cased. **Library policy**.
- An optional leading `BG` country code is removed before validation. **No separate grade**.
- Alphabet: digits only; an empty value or any non-digit is InvalidFormat. **No separate grade**.
- Length: 9 digits (legal-entity form) or 10 digits (personal form); any other length is InvalidLength, unless the value is a declared 13-digit branch ЕИК (next row). **No separate grade**.
- A 13-digit value whose first nine digits pass the 9-digit ЕИК check and whose 13th digit passes the BULSTAT branch check (2,7,3, 5 over digits 9–12 mod 11; on 10, 4,9,5,7; on 10 again, 0) — the ЕИК of a branch or subdivision — is rejected UnsupportedIdentifierClass instead of InvalidLength (declared class bg-eik-13). **Library policy**.
- 9-digit form (legal entity, ЕИК/БУЛСТАТ): Σ (i+1)·dᵢ mod 11 over the first eight digits; if that is 10, Σ (i+3)·dᵢ mod 11; then mod 10 — must equal digit 9. **Sourced**.
- The ten-digit EGN reading must encode a real calendar day. See [ЕГН](#bg-egn-provenance) for the sourced month offsets and the pre-1900 projection used in validation.
- 10-digit EGN term — check digit: Σ wᵢ·dᵢ over the first nine digits with weights 2,4,8,5,10,9,7,3,6, mod 11, then mod 10, equals digit 10. **Sourced**.
- 10-digit ЛНЧ (PNF, foreigner) term: Σ wᵢ·dᵢ over the first nine digits with weights 21,19,17,13,11,9,7,3,1, mod 10, equals digit 10 (`bg-vat-lnch-checksum`). **Corroborated**.
- 10-digit "other" NRA-number term: (11 − Σ wᵢ·dᵢ mod 11) mod 11 over the first nine digits with weights 4,3,2,7,6,5,4,3, 2 equals digit 10 (a result of 10 never matches) (`bg-vat-lnch-checksum`). **Corroborated**.
- 10-digit form: valid iff ANY of the EGN, ЛНЧ (PNF) or "other" terms passes (inclusive OR); if none passes, InvalidChecksum (InvalidDate only in the future birth date policy case). **No separate grade**.
- 10-digit EGN term — future birth date policy: an EGN reading whose birth date is after the reference date (`now`, default the current UTC time) fails the EGN term; when that is the only fault (checksum-valid EGN, no ЛНЧ or "other" match) the value is InvalidDate. **Library policy**.
- No leading-digit or positional rule is imposed on either form (deliberate non-enforcement). **Sourced**.
- EU-dispatcher path only (fromNationalNumber): a national number that still starts with `BG` after separator stripping is a doubled prefix and is InvalidFormat. **Library policy**.

**Rule sources**

- Validation and typed failures; shape per ЗРБ чл. 6(2) and the Registry Agency BULSTAT page (Fr-about2.html). «Кодът по БУЛСТАТ на лицата по чл. 3, ал. 1, т. 8 е 13-значен, като първите 9 цифри са кодът на юридическото лице.»
- [Registry Agency BULSTAT technical page (archived)](https://web.archive.org/web/20150416055434/http://bulstat.registryagency.bg/Fr-about2.html) — Registry Agency (BULSTAT register), archived 2015 (Wayback capture 20150416055434); last verified live 2015/2016. «Контролното число за деветцифровия Единен идентификационен код се изчислява по следния начин: изчислява се сумата: 1*а1+2*а2+3*а3+4*а4+5*а5+6*а6+7*а7+8*а8... остатъкът по модул 11... ако остатъкът е 10, се изчислява сумата…»
- The [ЕГН rules](#bg-egn-provenance) apply only to that candidate reading of a ten-digit value.

### Limits of the evidence

- **CORROBORATED.** 10-digit ЛНЧ (foreigner) checksum, weights [21,19,17,13,11,9,7,3,1] mod 10, and the weakest "other/NRA" term [4,3,2,7,6,5,4,3,2] (`bg-vat-lnch-checksum`). ЗБЛД чл. 16(4) (mfa.bg) delegates the ЛНЧ formation rule verbatim to a Council-of-Ministers act; that act was not located in Наредба № РД-02-20-9 (EGN only, verified via two copies incl. grao.bg), the МВР Правилник за издаване на българските лични документи, or the Държавен вестник (dv.parliament.bg) full-text search. Only secondary aggregators state the weights. **Open question.** The Council-of-Ministers act implementing ЗБЛД чл. 16(4) (an institutional request to МРРБ/ГД ГРАО or МВР).

- **UNSOURCED.** The `person` facet on the BG VAT number as a per-value possibility, not a fact (`bg-vat-person-possibility`). ППЗДДС ДР § 1 ал. 2 and ал. 1 т. 1 and т. 4 give natural persons a BG VAT number, and ал. 5 and 6 put sole traders and BULSTAT-registered natural persons on BG + ЕИК, so no form of the number is entity-only; no document found states the format of the NRA service number natural persons hold since 2024 (searched: the consolidated ППЗДДС, the 2023 amending regulation, the ЗДДС consolidated to ДВ бр. 69/2026; nra.bg answers automated clients with a CAPTCHA). Cost: the 3 VIES-confirmed company numbers in tests/Reality/corpora/bg-vat-issued.json are reported person. **Open question.** An NRA (НАП) publication of a structural rule separating a natural person's VAT number from an entity's.

### Issuance and scope

**Identifier `BG.VAT` — Идентификационен номер по ДДС.**

- **Issuing authority:** National Revenue Agency (Национална агенция за приходите, НАП)
- **English name:** VAT identification number
- **Structure as published:** BG + 9 or 10 digits

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`BG-PPZDDS`, `BG-PPZDDS-2023`). «Физическите лица са длъжни да се идентифицират за целите на закона с получения при регистрацията си идентификационен номер по ДДС за всички извършвани от тях доставки, представляващи независима икономическа дейност.» … «Идентификационен номер за целите на ДДС по чл. 94, ал. 2 от закона на регистрираните по закона лица е идентификационният номер по т. 1, пред който е поставен знакът "BG".».
- **Vat** — issued for this purpose, `Kind::Vat` declared (`TAXUD-ANNEX2`). «BG Идентификационен номер по ДДС».

### Sources

- [ANNEX 2: VAT IDENTIFICATION NUMBER (vat_in_ec_annexii.pdf, linked from 'VAT identification numbers')](https://taxation-customs.ec.europa.eu/document/download/f11bcabd-0b94-4e33-98d3-1d678daa2ee8_en?filename=vat_in_ec_annexii.pdf). European Commission, DG TAXUD. Current, accessed 2026-07-23. `TAXUD-ANNEX2`. Exact quotation unverified.

- [Правилник за прилагане на Закона за данък върху добавената стойност (ППЗДДС), ДР § 1 ал. 1 т. 1 и т. 4, ал. 2, 5 и 6, consolidation to ДВ бр. 54 от 25.06.2024](https://lex.bg/laws/ldoc/2135534826). Министър на финансите (Minister of Finance); consolidated text by lex.bg (Ciela Norma). Current (in force since 01.01.2007; § 1 ал. 1 т. 1 в) in its wording in force since 01.01.2024), accessed 2026-10-25. `BG-PPZDDS`. «Физическите лица са длъжни да се идентифицират за целите на закона с получения при регистрацията си идентификационен номер по ДДС за всички извършвани от тях доставки, представляващи независима икономическа дейност.»

- [Правилник за изменение и допълнение на ППЗДДС, ДВ бр. 55 от 27.06.2023, § 26 and § 37](https://lex.bg/bg/laws/ldoc/2137234228). Министър на финансите (Minister of Finance); text by lex.bg (Ciela Norma). In force (§ 26 from 01.01.2024), accessed 2026-10-25. `BG-PPZDDS-2023`. «За тези лица, считано от 1 януари 2024 г., идентификационният номер за целите на ДДС по чл. 94, ал. 2 от закона е служебният номер от регистъра по чл. 94, ал. 1 от закона, издаден за целите на прилагане на закона, пред който се поставя знакът "BG".»

- [Bulgaria - Information on Tax Identification Numbers][source-1]. OECD (jurisdiction-supplied by Bulgaria). Current, accessed 2026-07-23. `OECD-BG`. «In case of individuals the following TINs are used: 1. For Bulgarian citizens - Unified Civil Number (UCN) which consists of a block of 10 digits; 2. …»

### Related identifiers

- **`BG.LNCH` — Личен номер на чужденец / ЛНЧ** (Ministry of Interior). The authority issues it for: person, tax, social_security. ⚠ The quote behind person, tax, social_security does not name the identifier. Sources: [OECD (jurisdiction-supplied by Bulgaria)][source-1], [European Commission, DG TAXUD - European TIN Portal](https://ec.europa.eu/taxation_customs/document/download/5bd914b7-8eb6-4ca8-8f48-bf2ab550367d_en), [Ministry of Finance of the Republic of Bulgaria (minfin.bg), publishing the consolidated code][source-2].
- **`BG.UIC` — Единен идентификационен код / ЕИК / ЕИК по БУЛСТАТ** (Registry Agency (Агенция по вписванията) - Trade Register and BULSTAT Register). The authority issues it for: tax, company. Sources: [OECD (jurisdiction-supplied by Bulgaria)][source-1], [Ministry of Finance of the Republic of Bulgaria (minfin.bg), publishing the consolidated code][source-2].

- **`person` is a possibility, not a fact** (`bg-vat-person-possibility`): every value reports `Kind::Person`, because no form of the number is entity-only, so a company's nine-digit number is reported person too (all 3 VIES-confirmed numbers in the reality corpus are companies').
- **13-digit ЕИК/BULSTAT code of a branch or subdivision** (`bg-eik-13`, bg.vat): recognised offline and reported as `unsupported_identifier_class`. Thirteen digits, the first nine a valid ЕИК (ЗРБ чл. 6(2)), the 13th the Registry Agency's 2,7,3,5 / 4,9,5, 7 rule; all 29 NSSI-published codes pass. Trade-Register branch codes (no check digit stated) were not tested.
- **official number of the National Revenue Agency** (`bg-nra-official-number`, related type `Stdnum\BG\Vat`): declared, not recognised offline. Sources (retrieved 2026-10-25): [Данъчно-осигурителен процесуален кодекс, чл. 84](https://lex.bg/laws/ldoc/2135514513) — Народно събрание (lex.bg consolidated text, unofficial), to ДВ бр. 85/2026; [Bulgaria — Information on Tax Identification Numbers][source-1] — OECD (supplied by the NRA; secondary), 2016. The number by which the НАП identifies a registered person that has neither an ЕИК/БУЛСТАТ nor an ЕГН/ЛНЧ. ДОПК чл. 84, ал. 3 (lex.bg consolidation to ДВ бр. 85/2026, unofficial): «(3) Лицата, които не попадат в случаите по ал. 1 или 2, се идентифицират чрез служебен номер.» No primary source states its shape; Bulgaria's OECD TIN sheet (supplied by the NRA, 2016; secondary) gives «3. For other foreign citizens who are residents for tax purposes in Bulgaria – Official number from the National Revenue Agency (NRA) which consists of a block of 10 digits.» No `matches` predicate: ten digits is the width of `BG\Vat`'s personal branch, whose third check term may be this number's check, but no document that names the служебен номер states it, so the class cannot be set apart from a valid ten-digit BG VAT number.

**Open questions**

- Detection by kind: `Kind::Tax` on the BG VAT number stays undeclared, the texts read leave it ambiguous (known limitation)
- BG VAT: natural persons' VAT numbers since 2024 carry an NRA service number of unpublished format (known limitation)

Further source material: [Registry Agency BULSTAT formation page](https://web.archive.org/web/20160111055052/http://bulstat.registryagency.bg/Fr-about2.html) · [NRA-hosted ППЗДДС](https://nra.bg/wps/portal/nra/zakonodatelstvo/zakonodatelstvo_priority/0e7f1a61-36f1-4404-b29c-a4ad624151b5)

<a id="bg-egn-provenance"></a>

## ЕГН

`bg.egn` · `Stdnum\BG\Egn`

Native `fake()` also accepts [optional age bounds](../guide/generation.md#optional-age-bounds) (`?int $minAge = null, ?int $maxAge = null`). Omit both to preserve the original date domain. Age selection starts in 1900.

The structural and checksum rules are source-qualified. No issued-person corpus or personal-register check establishes their coverage across issued ЕГН values.

10 digits with century/month fields, calendar/nonfuture checks and EGN control.

**Generation.** Complete date 1800..2099; century month offsets; sex-parity serial 000..999.

**Encoded fields.** `encodedBirthDate(): ?DateTimeImmutable` returns midnight
UTC for the 1900–1999 and 2000–2099 branches. `usesPre1900Code(): bool` identifies
the +20 month offset. On this branch `encodedBirthDate()` returns `null` because
the century is uncertain. Validation and synthetic generation still use
the 1800s projection. `encodedSex(): Stdnum\Semantic\EncodedSex` reads digit
nine across all three branches. Even means male and odd means female.
The serial does not support a regional lookup here. These methods belong
only to the ЕГН field, including when another scheme accepts the same digits.

### Validation rules

- Whitespace, `.` and `-` are stripped; no other separator (slash, comma, colon) is accepted. **No separate grade**.
- Alphabet: digits only; an empty value or any non-digit is InvalidFormat. **Sourced**.
- Length: exactly 10 digits (`YYMMDDSSSC`). **Sourced**.
- Positions 1–6 encode YYMMDD. The month is unchanged for the 1900s, increased by 40 for 2000–2099 and by 20 for births through 1899. **Sourced**. Projecting the last group onto 1800–1899 is a **library policy**. An impossible date raises InvalidDate before the control check.
- future birth date policy: a decoded birth date later than the reference date (`now`, default the current UTC time) is InvalidDate. **Library policy**.
- Check digit: Σ wᵢ·dᵢ over the first nine digits with weights 2,4,8,5,10,9,7,3,6, mod 11, then mod 10, must equal digit 10. **Sourced**.

**Rule sources**

- [GRAO, Ordinance РД-02-20-9 of 21 May 2012, art. 104(1)–(3)](https://www.grao.bg/normact/NaredbaFunkcESGR.pdf#page=25), consolidated through 21 February 2025, identifies the field (“Единният граждански номер се състои от десет цифри”), the sex position (“деветата цифра обозначава пола на лицето”) and the historical limit (“до 31 декември 1899 г. включително”).

### Issuance and scope

**Identifier `BG.EGN` — Единен граждански номер / ЕГН.**

- **Issuing authority:** Ministry of Interior / ESGRAON civil registration (per the OECD sheet: 'The Unified Civil Number and the Personal Number of a Foreigner are assigned by the Ministry of Interior')
- **English name:** Unified Civil Number (UCN)
- **Structure as published:** 10 digits (YYMMDD with month offsets + serial including sex + check digit)

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`BG-ZGR-11`). «Единният граждански номер (ЕГН) е административен идентификатор на подлежащите на регистрация физически лица съгласно чл. 3, ал. 2. Това е уникален номер, чрез който физическите лица се определят еднозначно.» (ДОПК чл. 84(2), `BG-DOPK-84`, names it too: «единния граждански номер» is the definite form of «единен граждански номер»).
- **Tax** — issued for this purpose, `Kind::Tax` declared (`OECD-BG`). «In case of individuals the following TINs are used: 1. For Bulgarian citizens - Unified Civil Number (UCN) which consists of a block of 10 digits;».
- **Company** — distinct identifier, not declared (`BG-DOPK-84`).
- **Social security** — issued for this purpose, outside the registry vocabulary (`BG-DOPK-84`). «Идентификацията на физически лица, които не са вписани в търговския регистър, съответно в регистър БУЛСТАТ, се извършва чрез единния граждански номер или личния номер на чужденец.».

### Sources

- [Bulgaria - Information on Tax Identification Numbers][source-1]. OECD (jurisdiction-supplied by Bulgaria). Current, accessed 2026-07-23. `OECD-BG`. «In case of individuals the following TINs are used: 1. For Bulgarian citizens - Unified Civil Number (UCN) which consists of a block of 10 digits; 2. …»

- [Subject sheet: TIN structure and description, Version 25/02/2021, section 3 BG - Bulgaria (file TIN_by_subject_en/TIN_-_subject_sheet_-_2_structure_and_specificities_en.pdf)](https://ec.europa.eu/taxation_customs/document/download/5bd914b7-8eb6-4ca8-8f48-bf2ab550367d_en). European Commission, DG TAXUD - European TIN Portal. Current, accessed 2026-07-23. `EUTIN-BG`. «For identification of Bulgarian citizens: the Bulgarian National Revenue Agency (NRA) uses UCN (Unified Civil Number) as Personal Identification Number - TIN.... For identification of foreigners, …»

- [ДАНЪЧНО-ОСИГУРИТЕЛЕН ПРОЦЕСУАЛЕН КОДЕКС, чл. 84 'Идентификация на регистрираните лица'](https://lex.bg/laws/ldoc/2135514513) (earlier copy: [minfin.bg consolidation to ДВ бр. 1 от 3.01.2014][source-2]). Народно събрание; current text read in the lex.bg consolidation to ДВ бр. 85 от 15.09.2026 (2026-10-25), unchanged since ДВ бр. 34/2006, in force 01.01.2008. Current, accessed 2026-10-25. `BG-DOPK-84`. Exact quotation unverified.

- [Закон за гражданската регистрация, чл. 11(1)](https://www.cik.bg/upload/272344/8.+ZAKON_za_grajdanskata_registraciq.pdf). Народно събрание; Apis consolidation to ДВ бр. 85/2024 hosted by the Central Election Commission. Current, accessed 2026-10-25. `BG-ZGR-11`. «Единният граждански номер (ЕГН) е административен идентификатор на подлежащите на регистрация физически лица съгласно чл. 3, ал. 2.»

- **ЛНЧ (foreigner's personal number)** has a separate issuing field and no ЕГН birth-date semantics. A digit string can fit both contracts. Use the field on the issuing document to select the validator. [ЛНЧ provenance](bg.md#bg-pnf-provenance), [personal VAT branch](bg.md#bg-vat-provenance)

- **personal number of an EU, EEA or Swiss citizen (ЛН)** (`bg-ln`, related type `Stdnum\BG\Egn`): declared, not recognised offline. Sources (retrieved 2026-10-25): [Закон за българските лични документи, чл. 16](https://lex.bg/laws/ldoc/2134424576) — Народно събрание (lex.bg consolidated text, unofficial), to ДВ бр. 52/2025; [Правилник за издаване на българските лични документи](https://lex.bg/laws/ldoc/2135663268) — Министерски съвет (lex.bg consolidated text, unofficial), to ДВ бр. 109/2025. The personal number Bulgaria gives EU, EEA and Swiss citizens with free-movement rights and their family members — distinct from the ЕГН `BG\Egn` models and from the ЛНЧ (`bg-lnch`). Закон за българските лични документи чл. 16, ал. 5 (lex.bg consolidation to ДВ бр. 52/2025, unofficial; the statute is in force): «Личният номер идентифицира еднозначно гражданите на ЕС, на държавите - страни по Споразумението за ЕИП, или на Конфедерация Швейцария, които не са български граждани и се ползват с правото на свободно придвижване, и членовете на техните семейства, които не са граждани на ЕС, на държавите - страни по Споразумението за ЕИП, или на Конфедерация Швейцария.» The same paragraph delegates its structure: «Начинът на неговото формиране се определя с акт на Министерския съвет.» That act of the Council of Ministers was not located and no primary source states the number's width, so no shape is decidable and no `matches` predicate is given. The rules for issuing identity documents name all three numbers side by side: «Заявлението не се приема при установена липса или несъответствие на единен граждански номер (ЕГН), личен номер на чужденец (ЛНЧ), личен номер (ЛН), имена и/или месторождение с данните в НАИФ» RESIDUAL: a ЛН sharing the ten-digit field of the ЕГН and ЛНЧ meets `BG\Egn` and `BG\Vat` as a same-shape value that nothing published sets apart from a valid ЕГН or BG VAT number.

Further source material: [GRAO's published ordinance RD-02-20-9, art.104](https://www.grao.bg/normact/NaredbaFunkcESGR.pdf)

<a id="bg-postcode-provenance"></a>

## Bulgarian national пощенски код

`bg.postcode` · `Stdnum\BG\Postcode`

**Accepted for the four-digit national field.** `bg.postcode` represents the code of the universal postal service operator under CRC Decision 656 of 14 July 2011 (State Gazette 79, 11 October 2011). Article 2 names it “национален пощенски код” and specifies “Пощенският код е четирицифрено число”. Supplementary provision §1 defines nine consecutive zones from 1000–1999 through 9000–9999. The UPU prints 4000 Plovdiv, 1680 Sofia and 3264 Mechka. **SOURCED** for four contiguous decimal digits, first digit 1–9. Domestic Cyrillic and international Latin address lines use the same numeric field. [State Gazette, formation rules](https://dv.parliament.bg/DVWeb/showMaterialDV.jsp?idMat=57128) · [CRC list of postal instruments](https://crc.bg/bg/rubriki/128/podzakonovi-aktove-po-zakona-za-poshtenskite-uslugi) · [UPU Bulgaria](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/bgrEn.pdf)

**Period and generation.** The CRC has published a consultation for a revised coding system under Decision 115 of 16 April 2026. This contract covers the documented four-digit national field. Property-level extensions, other operators’ codes and a possible transition require their own operative specification and examples. The Faker draws once from 1000–9999. Regional and locality assignment remain unchecked. [CRC, 2026 proposed coding system](https://crc.bg/bg/statii/2995/komisiqta-za-regulirane-na-saobshteniqta-s-reshenie-na-krs-115-ot-16-04-2026-g-prie-proekt-na-sistema-za-obrazuvane-na-poshtenskite-kodove-na-mrejata-na-poshtenskiq-operator-sas-zadaljenie-za-izvarshvane-na-universalnata-poshtenska-usluga-i-na-drugite-poshtenski-operatori)

<a id="bg-passport-provenance"></a>

## Bulgarian passport: qualified historical decimal representation

`bg.passport` · `Stdnum\BG\Passport`

This profile covers **PARTIAL, historical receiving-format scope**.
`Stdnum\BG\Passport` accepts exactly nine ASCII decimal digits. The representation
is independently corroborated for the Bulgarian passport input described by the
Central Election Commission in March 2013. It is not an exhaustive issuing rule,
a qualification of every number in the 2010 generation, or a claim about the new
passport generation introduced on 27 April 2026. Legitimate numbers outside this
historical envelope may be rejected. No issue date or document generation is
inferred from a lexical match.

Detection is FORMAT_ONLY, with no checksum corroboration. Significant leading
zeros are retained. The independently qualified LEXICAL_ONLY Faker makes nine
decimal draws; generation promises neither assignment nor nonassignment,
reservation, uniqueness, a fictional holder or a usable travel document.

No personal passport lookup, holder dataset or verification submission was used.

1. **Historical passport input identity and field — SOURCED receiving rule.**
   Bulgaria's [Central Election Commission decision 2183-НС, 21 March 2013](https://www.cik.bg/bg/decisions/2183/2013-03-21)
   specifies an application for voting abroad in the May 2013 election. Section
   II.3(д) names the identity-document choice as
   “вид на документа за самоличност - лична карта или паспорт”. Its following
   document-number instruction uses “в полето с дължина от 9 символа” and
   “само цифрите”. The preceding II.3(г) separately identifies the ten-position
   EGN. Thus the inspected requirement explicitly includes passports and is not
   borrowed from the EGN. This is a dated requirement of a competent receiving
   authority, not passport-issuing legislation or a published allocation table.

2. **Nine-decimal national representation — CORROBORATED
   (`bg-passport-historical-envelope`).** Microsoft's independent
   [Bulgarian passport DLP definition](https://learn.microsoft.com/en-us/purview/sit-defn-bulgaria-passport-number),
   updated 19 August 2024, explicitly describes nine digits without separators.
   It corroborates the nine-position historical receiving requirement; its role
   is a detector envelope, not issuing authority. The accepted domain contains
   1,000,000,000 strings. All-zero bodies and every final decimal are accepted
   because no allocation restriction or separate national checksum was qualified.
   Many unallocated values and other nine-digit document numbers can therefore
   match. Neither source proves a complete national census or universal history.

3. **Ordinary passport generations — SOURCED identities, unqualified grammar
   continuity.** [PRADO BGR-AO-02001](https://www.consilium.europa.eu/prado/en/BGR-AO-02001/index.html)
   identifies the ordinary Bulgarian passport first issued 29 March 2010.
   [BGR-AO-01005](https://www.consilium.europa.eu/prado/en/BGR-AO-01005/index.html)
   identifies an older ordinary model, no longer valid after 28 March 2015.
   Neither inspected textual description states a complete numbering grammar.
   The 2010 biodata image was located, but direct retrieval returned HTTP 403
   and the research interface supplied no inspectable bitmap. No image number
   is credited or transcribed. The dated CIK requirement does not independently
   qualify either whole PRADO generation.

4. **Current-generation gap — UNSOURCED continuity
   (`bg-passport-2026-history-allocation`).** The Interior Ministry's
   [27 April 2026 announcement](https://www.mvr.bg/razgrad/информационен-център/пресцентър/новини/90243)
   announces a new passport model from that date. The announcement establishes
   the transition but gives no number grammar. Its available image is an office
   photograph, not a passport specimen. Bounded searches of MVR, MFA, PRADO and
   the Commission's 2014 OCS analysis did not qualify a modern grammar. The OCS
   Bulgarian row concerns the EGN and supplies no passport rule. Current ordinary,
   temporary, service, diplomatic, seafarer and other travel-document classes,
   earlier history and actual serial allocation remain outside the qualified
   scope. No two-letter rule from identity cards is transferred to passports.

5. **Exact representation and privacy policy.** Parsing requires ASCII and preserves the exact spelling. Library diagnostics redact the input. An extra ICAO MRZ control is not part of the national
   number; TD3 remains separate. No expiry, authenticity, issuance, holder,
   status, ownership or travel-entitlement conclusion follows from parsing.

7. **Open reality and release risks.** No issued-person population oracle was
   used. The historical authority input rule and detector do not establish zero
   false negatives. Current-generation completeness, older classes and allocation
   stay open, alongside the cost of accepting unallocated decimal strings.

<a id="bg-pnf-provenance"></a>

## Bulgarian personal number of a foreigner (ЛНЧ)

`bg.pnf` · `Stdnum\BG\Pnf`

**PARTIAL.** Article 16(4) of the Bulgarian Identity Documents Act identifies the personal number for a foreigner. Its historical and amended scope includes specified classes of residents and, since the 2018 amendment, the stated NATO personnel and dependants. Article 16(5) defines a separate personal number for eligible EU/EEA/Swiss citizens and family members. The jurisdiction-supplied TIN sheet names the Ministry of Interior and the use of the PNF for individual tax identification. NSSI instructs health professionals to mark which identification field they supplied. No immigration, civil or social-security status can be inferred from these ten digits. [Ministry of Interior consolidated Act, art. 16](https://www.mvr.bg/upload/23152/zakon-za-balgarskite-lichni-dokumenti-zagl-izm-dv_66.pdf), [Bulgarian TIN sheet, §§I–II][source-1], [NSSI field instructions](https://www.noi.bg/organi-na-meditsinskata-ekspertiza/ukazaniya-za-popylvane-na-bolnichen-list/)

- **Compact digits.** **SOURCED.** The Bulgarian submission names the “Personal Number of a Foreigner which consists of a block of 10 digits”. NSSI independently describes ten horizontal positions on the form. Accept ten contiguous ASCII digits, including leading zeros. Internal whitespace, a VAT prefix and travel-document lettering fall outside this spelling. The immigration document number, the civil EGN, the separate LN and the NRA service number can refer to different administrative fields even where their strings overlap. [Bulgarian TIN sheet][source-1], [NSSI instructions](https://www.noi.bg/organi-na-meditsinskata-ekspertiza/ukazaniya-za-popylvane-na-bolnichen-list/).

- **Final position.** **CORROBORATED** for the NSI's 2014 enterprise-group register input. Its annex gives the first nine weights 21, 19, 17, 13, 11, 9, 7, 3, 1 and the sum modulo 10. NSI is a downstream user and cites no issuance instrument. Python and JavaScript can share that convention and their agreement adds no independent issuing evidence. **UNSOURCED** for applying it to every MVR issue or period. The standalone contract accepts every final digit and reports format-only corroboration. A mistyped control and unrelated ten-digit numbers may pass. [NSI Annex 6](https://web.archive.org/web/20240421034802id_/https://www.nsi.bg/sites/default/files/konkursi/RGP_OPAK_2014_Annex_6.pdf), [existing VAT branch, bg.vat](bg.md#bg-vat-provenance).

Article 16(4) delegates formation to the Council of Ministers. Searches of the Ministry's published act, the State Gazette and the Council's formation provisions did not establish the operative PNF equation. DG TAXUD FS-TIN v7 table 8 uses the EGN's date and month offsets with different weights. It cannot support PNF date, sex, allocation or checksum rejection. Synthetic fixtures cover all terminal digits, significant zeros and malformed inputs. No personal existence test or reserved fictional range was available. String conversion and JSON return canonical text. Select the masked format for display. [Official Gazette](https://dv.parliament.bg/DVWeb/showMaterialDV.jsp?idMat=153340), [DG TAXUD FS-TIN v7, table 8](https://taxation-customs.ec.europa.eu/document/download/d416448b-e055-472d-b0e0-4ffc07a7a407_en)

**Native test-data construction.** Nine decimal body positions including leading zeros and the final digit used in the 2014 NSI reporting field. The NSI reporting equation has CORROBORATED status for this specific downstream field.

[source-1]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/bulgaria%20-%20tin.pdf
[source-2]: https://www.minfin.bg/upload/13418/DANYCNOOSIGURITELEN_PROCESUALEN_KODEKS.pdf
