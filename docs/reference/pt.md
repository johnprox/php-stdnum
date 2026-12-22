# Portugal

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Portuguese Cartão de Cidadão document number](#pt-citizen-card-provenance)
- [Portuguese código postal](#pt-codigo-postal-provenance)
- [Portuguese passport numbers: current and historical statutory representations](#pt-passport-provenance)
- [NIF across personal, tax and VAT registers](#pt-nif-multi-facet)
- [Portuguese VAT (NIF)](#pt-vat-provenance)

<a id="pt-citizen-card-provenance"></a>

## Portuguese Cartão de Cidadão document number

`pt.citizen_card` · `Stdnum\PT\CitizenCard`

**Document fields.** [AMA v1.0 §2.1][source-2] distinguishes “D- Número de
Identificação Civil”, “A – Versão” and two controls in the printed layout
below. `civilNumberDigits(): string` returns the eight digits before
`civilCheckDigit(): string`. `versionCode(): string` returns the
two uppercase alphanumeric positions and `documentCheckDigit(): string`
the final digit. For example, `CitizenCard::parse('00123456 9 a18')->versionCode()`
returns `'A1'`. A successful whole-document check does not independently
validate the supplied civil control. The version code gives no issuance
date, current card status or chip specification.

The twelve-position card document number with the AMA whole-document control.

**Generation.** Mirrored eight-digit civil body, civil control 0, version ZZ and AMA whole-document control.

**PARTIAL.** Article 17 of Lei 7/2007 assigns a “número de documento” to each Cartão de Cidadão to identify its physical support. Its final three characters follow the holder's civil identification field. The card separately carries the civil, tax (NIF), health and social-security numbers. Its technical version, access number (CAN) and expiry date serve other purposes. The registry uses the Document facet. [Lei 7/2007, articles 7, 16 and 17][source-1]

- **Document positions.** **SOURCED.** AMA's *Validação de Número de Documento do Cartão de Cidadão*, v1.0 (26 January 2009), §2.1 gives “Formato: DDDDDDDD C AAT”. Eight decimal civil-number positions and one decimal civil check character precede two alphanumeric version characters and the decimal document control. The accepted spellings are compact or single ASCII spaces at the two illustrated boundaries. ASCII letters fold to uppercase and zeros keep their positions. Other punctuation and civil identification alone fail. [AMA specification, §§2.1–2.3][source-2].

- **Full-document check.** **SOURCED.** AMA says “A fórmula de validação efectua a verificação usando o número de documento completo.” Map A–Z to 10–35 as individual values. Starting at the rightmost control, double every second value, subtract nine once from each doubled result of ten or more, and require the sum modulo ten to be zero. Ordinary decimal Luhn after expanding letters to digit strings would reject the worked specimen 00000000 0 ZZ4. The civil check position participates in the document calculation. The specification gives no separate civil-number rejection step. Mistyped bodies can still preserve the complete checksum. [AMA specification, §§2.2–2.3](https://www.autenticacao.gov.pt/documentos).

- **Editions and scope.** **SOURCED** for the AMA twelve-position profile. The 2024 statutory templates still show document and civil identification fields on the ordinary card and distinguish the provisional card. IRN dates the redesigned model to 11 June 2024. Its national-card front illustrates all twelve positions, and the printed final digit agrees with AMA’s algorithm. The illustration’s personal fields are excluded from package fixtures. Autenticação.gov's promotional artwork illustrates nine bold civil-number digits followed by a separate digit and three-character suffix. Its printed expiry predates the redesign and its machine-readable face contains placeholder zeros. This artwork is insufficient evidence of a distinct issued thirteen-position series or its arithmetic. Coverage of such a series, provisional issues and earlier Bilhete de Identidade numbers is **UNSOURCED**. A valid document outside the technical profile can fail. [Portaria 169/2024/1, Annex I](https://files.diariodarepublica.pt/1s/2024/06/11700/0000200011.pdf), [IRN, 2024 national-card front](https://irn.justica.gov.pt/Documentos-de-Identificacao/Cartao-de-Cidadao), [Autenticação.gov card illustration](https://www.autenticacao.gov.pt/o-cartao-de-cidadao).

The official worked illustration and synthetic control pairs qualify the documented algorithm. The middleware SDK supports physical test cards and a test certificate chain. Its test-mode instructions and the worked example supply no generative civil field or reusable allocation. Generation uses independently constructed civil components. String conversion and JSON return canonical text. Select the masked format for display. No civil registry, personal records or card chip was accessed. Issuance, ownership and document status remain unverifiable offline. [Autenticação.gov SDK, test mode](https://amagovpt.github.io/docs.autenticacao.gov/manual_sdk.html)

**Native generation.** The University of Coimbra’s data protection office identifies the “dígito de controlo do número de identificação civil”. Its Parecer 47/2022 §§37–38 describes the eight civil weights 9 through 2, division by 11 with the civil digit, and first version ZZ in footnote 35. Draw a four-digit half 0001–9999 and append its reversal. Each mirror pair has combined weight 11, so civil check 0 satisfies that receiving rule for all 9,999 bodies, including significant zeros. Use ZZ and complete the sourced AMA document equation. No test card or civil record is copied. The issuing register supplies no allocation or holder guarantee. [Coimbra Parecer 47, p. 7](https://www.uc.pt/site/assets/files/475840/20220729_parecer_47_epd_1_uc.pdf) · [AMA CC technical documents](https://www.autenticacao.gov.pt/documentos)

<a id="pt-codigo-postal-provenance"></a>

## Portuguese código postal

`pt.codigo_postal` · `Stdnum\PT\CodigoPostal`

`pt.codigo_postal` models the numeric part of the Portuguese código postal. CTT says “Tem 7 algarismos” and “Os 4 primeiros são sempre separados dos últimos 3 por um hífen.” It gives 6160-152 and 2500-663. The UPU also gives 2725-079. **SOURCED** for seven decimal positions, the 4–3 hyphen and significant zeros in the suffix. The designation following the number is a separate textual part of the address. [CTT, structure and examples](https://www.ctt.pt/ajuda/particulares/enviar/codigos-postais/o-que-sao) · [UPU, Portugal](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/prtEn.pdf)

**Region and generation.** The Portuguese entry of the Commission’s national sheets identifies the first digit as one of nine postal regions. CTT’s domestic parcel routing table lists all nine from 1xxx to 9xxx. It explicitly includes the Azores and Madeira in the ninth. **SOURCED** for leading 1–9 in this ordinary national profile. The source-constrained Faker draws one seven-digit number with a nonzero region. The scalar accepts the seven-digit canonical form and the postal hyphenated form. A four-digit routing prefix alone does not complete a current code. Delivery centre, street segment, locality and historic allocation require other information. [EC national sheets, Portugal](https://www.bzst.de/SharedDocs/Downloads/DE/EU_Zinsrichtlinie/EU_PLZ_dtVersion_ohneAngabeDE.pdf?__blob=publicationFile&v=3) · [CTT, national parcel routing table](https://www.ctt.pt/empresas/encomendas-e-correio/enviar/correio/enviar-para-portugal/encomenda-postal)

<a id="pt-passport-provenance"></a>

## Portuguese passport numbers: current and historical statutory representations

`pt.passport` · `Stdnum\PT\Passport`

This profile covers **PARTIAL** national historical/allocation scope.
`Stdnum\PT\Passport` accepts one or two uppercase ASCII letters followed by six
ASCII digits. The two-letter form is the current statutory representation; the
one-letter form is retained from the earlier law. An issue date is neither
required nor inferred. Significant zeros are preserved. Detection is FORMAT_ONLY
and exposes no checksum corroboration or document-class inference.

The Faker samples only the current two-letter lexical form. Its output is a
synthetic structure, with no guarantee of assignment, nonassignment, reservation,
uniqueness, a fictional holder or a usable travel document. Parsing establishes
no authenticity, identity, issuance, current status, expiry or travel eligibility.
ICAO MRZ controls remain separate; TD3 and the existing passport contracts are
unchanged.

Research used public documentation,
without personal datasets, holder searches or submissions to an authority.

1. **Current identifier, layout and width — SOURCED.** The Portuguese official
   journal's [consolidated Decree-Law 83/2000](https://diariodarepublica.pt/dr/legislacao-consolidada/decreto-lei/2000-34461675)
   is marked in force, last amended 7 April 2025. Article 3 names
   “O passaporte eletrónico português (PEP)” and describes its serial as
   “duas letras e seis algarismos”. This is the national serial printed,
   engraved and perforated on the document, rather than a separate application
   reference or an MRZ control. Articles 2 and 3 cover the electronic common,
   diplomatic, special and foreigner passport categories. Article 38-B separately
   prescribes the same two-letter/six-digit width for temporary passports.
   Number syntax alone cannot select one of those categories.

2. **Amendment, effective date and continuity — SOURCED.**
   [Decree-Law19/2018](https://diariodarepublica.pt/dr/detalhe/decreto-lei/19-2018-114857711),
   published 14 March 2018 in Diário da República 52/2018, changes both article 3
   and article 38-B to two letters plus six digits. Its article 6 makes the
   amendment effective the following day,15 March 2018. Its transitional article 3
   preserves passports issued under the earlier legislation. These dates
   identify the legal provisions; the API does not require an issuance date or
   certify expiry. The consolidated text is a navigation aid; the original
   amending act was independently read as well.

3. **Earlier electronic and temporary representations — SOURCED.**
   [Decree-Law138/2006](https://diariodarepublica.pt/dr/detalhe/decreto-lei/138-2006-539241),
   published 26 July 2006 in Diário da República 143/2006, calls the identifier
   “O passaporte electrónico português (PEP)” and article 3 specifies
   “uma letra e seis algarismos”. Article 38-B's temporary document has the same
   one-letter/six-digit shape. The official consolidation dates these provisions
   from 31 July 2006 until the 2018 amendment. This earlier text continues to source
   the formation of the documents issued under it. The law's later replacement
   supplies no justification for rejecting every historical one-letter serial.
   Complete pre-2006 numbering, allocation and class history remain unqualified.

4. **Issuer and PRADO context — SOURCED context, not an allocation table.**
   [Justiça's PEP guidance](https://justica.gov.pt/Registos/Identificacao/Passaporte-eletronico),
   visibly updated 29 October 2026, identifies the current PEP service and IRN
   application channels, but supplies no additional serial grammar. PRADO's
   [PRT-AO-04001](https://www.consilium.europa.eu/prado/en/PRT-AO-04001/index.html)
   is an ordinary model first issued 10 July 2017; its page describes the 48-page
   variant from 14 August 2018. The earlier
   [PRT-AO-01002](https://www.consilium.europa.eu/prado/en/PRT-AO-01002/index.html)
   was first issued 28 August 2006. The separately identified temporary
   [PRT-AP-02001](https://www.consilium.europa.eu/prado/en/PRT-AP-02001/index.html)
   was first issued 17 April 2015. Model-introduction dates do not prove a complete
   serial-to-generation mapping or override the statutory change. Readable page
   text was obtained; direct image acquisition encountered a browser check.
   No image-only serial was transcribed into the test corpus or claimed checked.

5. **Alphabet, normalization and allocation — CORROBORATED lexical
   representation; UNSOURCED allocation residual
   (`pt-passport-alphabet-allocation`).** The acts say letters and digits without
   enumerating every allocated letter. The qualified API uses uppercase A–Z and
   decimal 0–9, including I/O/Q, leading zeros and all-zero digit bodies, without
   treating them as assigned series. Lowercase, diacritics, Unicode lookalikes,
   separators and outer whitespace are not normalized into this representation.
   The broad union admits 702,000,000 strings; unknown allocation can therefore
   produce false positives. Exact allocated alphabets and universal historical
   applicability remain open; no reduced alphabet, zero ban or letter-series
   exclusion is invented. ASCII-only exact input and full masks are library
   boundary policies, not statutory issuance guarantees.

6. **Checksum and comparison limits.** The reviewed primary acts state the
   national serial's structure without establishing a separate national checksum;
   none is enforced. Microsoft's
   [DLP definition](https://learn.microsoft.com/en-us/purview/sit-defn-portugal-passport-number),
   updated 19 August 2024, still describes only one letter/six digits and no checksum.
   It is historical corroboration, not authority to reject the 2018 two-letter
   format. The actual pinned stdnum-js1.16.0 `pt/passport.ts` at archive commit
   c9b0b954ba054297733b887f875b4fefd9f8b38b accepts one/two A–Z letters plus six
   digits after Unicode/case/separator cleanup. Its PHP mapping remains PARTIAL:
   identity and bare structural forms overlap, while normalization and sensitive
   output contracts deliberately differ. No third-party library is normative.

8. **Open reality and completeness risks.** No personal existence oracle or
   real-issued personal corpus is used. False-negative risk remains open under
   issued-example; the statutes prove their declared rules, not population completeness.
   The reviewed material establishes no complete pre-2006, obsolete collective,
   emergency title or other archival grammar. Título de viagem única is a
   separate document, not a passport serial accepted by inference. Letter
   allocation and sample-image gaps remain explicit.

<a id="pt-nif-multi-facet"></a>

## NIF across personal, tax and VAT registers

The Portuguese *número de identificação fiscal* (NIF) identifies a taxpayer. For VAT purposes, `pt.vat` checks the nine-digit NIF and its weighted modulo-11 control. `Stdnum\PT\Vat` appears in the Vat, Company, Person and Tax scopes. A valid number does not establish a holder's legal form or VAT registration. [Portuguese VAT and NIF rules](#pt-vat-provenance)

<a id="pt-vat-provenance"></a>

## Portuguese VAT (NIF)

`pt.vat` · `Stdnum\PT\Vat`

**Generation**

BMF, [Information über die Konstruktionsregeln der
Umsatzsteuer-Identifikationsnummern (UID), November 2020](https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf),
p. 18, identifies «PT – Portugiesische UID» and a nine-digit «VAT format», first
digit greater than zero. It publishes body weights `9,8,7,6,5,4,3,2` and
`11 − (sum mod 11)`, with both 10 and 11 replaced by 0. This is an official
cross-country publication; the Member State publication-approval statement does
not provide AT's original technical text. Consequently the formula stays
**CORROBORATED** under Authority and scope, with BMF now a documentary witness independent of
the oracle lineage and the Wikipedia/Madeira copy.  AT's [2019 NIF
notice](https://info.portaldasfinancas.gov.pt/pt/destaques/Paginas/Nota_Informativa_20190704_NIF_Gama.aspx),
re-read 2026-11-05, independently names NIF and says «um número composto por nove
dígitos, sendo os oito primeiros sequenciais e o último um dígito de controlo».
The national VAT-to-NIF bridge remains the RITI art. 27.º n.º 5 citation above.

`fake(?int $seed = null, ?DateTimeImmutable $now = null): static` draws eight body
digits with the first in 1–9 and directly appends that check. It is date-free;
`now` is ignored and selects no allocation period. No natural-person, company or
category selector is exposed. A random leading digit does not establish an actual
holder class or allocation within that category. The existing parser and its
branch facets remain unchanged.

The independent tests manually anchor all eleven body residues, including 0 and
1 both yielding control 0, and exercise 2,000 deterministic seeds. Bodies are
algorithm-constructed without holder lookups; no issuance, non-allocation,
uniqueness or reserved test range is asserted. No synthetic value is submitted to
VIES. Existing authority corpora remain the reality evidence for the unchanged
validator.

### Validation rules

- Separators stripped and the value upper-cased before any check: whitespace, '-', '.', '/', ',', ':' (Support\VatSeparators::strip, the one VAT separator set shared with EU\Vat). **Library policy**.
- One leading 'PT' country code is optional and stripped; on the EU\Vat dispatcher path (fromNationalNumber) a value still leading with 'PT' is a doubled prefix -> InvalidFormat. **No separate grade**.
- Alphabet: after normalisation every character must be a digit (ctype_digit); an empty value or any non-digit -> InvalidFormat. **Sourced**.
- Length: exactly 9 digits, else InvalidLength. **Sourced**.
- First digit non-zero: a nine-digit value starting with 0 -> InvalidFormat. **Sourced**.
- Checksum: weights 9,8,7,6,5,4,3, 2 over digits 1–8; 11 − residue, with complements 10 and 11 mapped to 0; mismatch is InvalidChecksum. **Corroborated**.
- The parser requires a nonzero first digit and does not check it against a list of taxpayer categories (`pt-vat-no-category-whitelist`). **No separate grade**. [VIES](https://europa.eu/youreurope/business/finance-and-tax/vat/check-vat-number-vies/index_en.htm) reports registration for intra-EU VAT transactions for a complete number. It cannot validate a category prefix.
- Per-value facet (BranchFaceted::kinds()): a leading digit 1-4 is the natural-person range -> {Vat, Person, Tax}. **Sourced**.
- Per-value facet (BranchFaceted::kinds()): a leading digit 5-9 is entity space -> {Vat, Tax, Company}; digit 8 is deliberately not claimed as a natural person, and the finer ranges (70x, 90x, 98x...) are not modelled. **Sourced**.

**Rule sources**

- [Regime do IVA nas Transações Intracomunitárias (RITI), artigo 27.º n.º 5](https://diariodarepublica.pt/dr/legislacao-consolidada/decreto-lei/1992-34554675) — Diário da República, consolidated text of Decreto-Lei n.º 290/92, version of 24-3-2025 (Ministério das Finanças), retrieved 2026-11-02 (status: current). «as faturas referidas nos números anteriores devem ainda conter o número de identificação fiscal do sujeito passivo do imposto, precedido do prefixo 'PT'»
- [Decreto-Lei n.º 14/2013, de 28 de janeiro, art. 4.º n.º 1][source-3] — Diário da República, 1.ª série — N.º 19 — 28 de janeiro de 2013 (Ministério das Finanças), retrieved 2026-07-23 (status: current). «O NIF a atribuir às pessoas singulares, sejam cidadãos nacionais ou estrangeiros, é um número composto por nove dígitos, sendo os oito primeiros sequenciais e o último um dígito de controlo.»
- [Decreto-Lei n.º 14/2013, arts. 4.º n.º 2, 11.º n.º 3 and 16.º n.º 2][source-4] — Diário da República, consolidated text, version of 31-8-2020 (Ministério das Finanças), retrieved 2026-11-02 (status: current); [art. 13.º n.º 2 of the RNPC regime annexed to Decreto-Lei n.º 129/98](https://diariodarepublica.pt/dr/legislacao-consolidada/decreto-lei/1998-34526475) — Diário da República, consolidated text, version of 23-9-2019 (Ministério da Justiça), retrieved 2026-11-02 (status: current).
- [BMF UID construction rules, November 2020, p. 18](https://www.bmf.gv.at/dam/jcr:d6794f8f-d321-43df-9840-1a841f9bf5dc/BMF_UID_Konstruktionsregeln_Stand_November%202020.pdf); official cross-country publication, retrieved 2026-11-05; national AT technical original not obtained. «PT – Portugiesische UID»; «VAT format» (nine numeric digits)
- [Decreto-Lei n.º 14/2013, art. 4.º n.º 2 (Registry and detection; class docblock)][source-3] — Diário da República, 1.ª série — N.º 19 — 28 de janeiro de 2013 (Ministério das Finanças), retrieved 2026-07-23 (status: current).
- [Decreto-Lei n.º 14/2013 art. 11.º(3) and 16.º(2); art. 13.º(2) of the RNPC regime annexed to Decreto-Lei n.º 129/98 (Registry and detection; class docblock)][source-3] — Diário da República, 1.ª série — N.º 19 — 28 de janeiro de 2013 (Ministério das Finanças); art. 11.º n.º 1 quoted as in force: [consolidated text, version of 31-8-2020][source-4], retrieved 2026-11-02. «O NIF das entidades abrangidas pelo regime jurídico do Registo Nacional de Pessoas Coletivas (RNPC) corresponde ao Número de Identificação de Pessoa Coletiva (NIPC) que for atribuído por esta entidade»

### Limits of the evidence

The formula remains `pt-vat-nif-checkdigit` (CORROBORATED): BMF p. 18 now documents it independently, but an AT technical original is still owed. The broader acceptance without a category whitelist remains `pt-vat-no-category-whitelist` (UNSOURCED); it is unchanged by generation. See the generation evidence above and Registry\Provenance for the search and closure conditions.

### Issuance and scope

**Identifier `PT.NIF` — número de identificação fiscal.**

- **Issuing authority:** Autoridade Tributária e Aduaneira (AT) for natural persons and for entities outside the RNPC regime; Registo Nacional de Pessoas Coletivas (RNPC), Instituto dos Registos e do Notariado, for legal persons
- **English name:** Tax identification number
- **Structure as published:** 9 digits, the first 8 sequential and the 9th a check digit; leading digits denote the holder class (1-3 natural persons, 45 non-resident natural persons subject only to final withholding, 5 corporations/public entities, 6 State, 70/71/72 inheritances / non-resident corporations / investment funds, 90/91 irregular companies, 98 non-resident corporations, 99 civil partnerships)

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`PT-DL14`). «O NIF a atribuir às pessoas singulares, sejam cidadãos nacionais ou estrangeiros, é um número composto por nove dígitos, sendo os oito primeiros sequenciais e o último um dígito de controlo.».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`PT-DL14`). «O número de identificação fiscal, abreviadamente designado por NIF, é um número sequencial destinado exclusivamente ao tratamento de informação de índole fiscal e aduaneira».
- **Vat** — issued for this purpose, `Kind::Vat` declared (`PT-RITI`). «as faturas referidas nos números anteriores devem ainda conter o número de identificação fiscal do sujeito passivo do imposto, precedido do prefixo 'PT'».
- **Company** — issued for this purpose, `Kind::Company` declared (`PT-DL14`). «O NIF das entidades abrangidas pelo regime jurídico do Registo Nacional de Pessoas Coletivas (RNPC) corresponde ao Número de Identificação de Pessoa Coletiva (NIPC) que for atribuído por esta entidade».
- **Social security** — distinct identifier, outside the registry vocabulary (`PT-NISS`).

### Sources

- [Decreto-Lei n.º 14/2013, de 28 de janeiro (arts. 2.º, 3.º, 4.º, 11.º)][source-3]; art. 11.º n.º 1 as in force: [consolidated text, version of 31-8-2020][source-4], retrieved 2026-11-02. Diário da República, 1.ª série — N.º 19 — 28 de janeiro de 2013 (Ministério das Finanças). Current, accessed 2026-07-23. `PT-DL14`. «O número de identificação fiscal, abreviadamente designado por NIF, é um número sequencial destinado exclusivamente ao tratamento de informação de índole fiscal e aduaneira, …»

- [Nota informativa — Atribuição de Nova Gama de NIF a Pessoas Singulares (4 de julho de 2019)](https://info.portaldasfinancas.gov.pt/pt/destaques/Paginas/Nota_Informativa_20190704_NIF_Gama.aspx). Autoridade Tributária e Aduaneira (Portal das Finanças). Current, accessed 2026-07-23. `PT-AT2019`. «a Autoridade Tributária e Aduaneira (AT), iniciou, na presente data, a atribuição de uma nova gama de número de identificação fiscal (NIF) às pessoas singulares, cujo algarismo inicial é 3.»

- [Regime do IVA nas Transações Intracomunitárias (RITI), the annex to Decreto-Lei n.º 290/92, artigo 27.º n.º 5 — consolidated text, version of 24-3-2025](https://diariodarepublica.pt/dr/legislacao-consolidada/decreto-lei/1992-34554675). Diário da República, consolidated legislation (Ministério das Finanças). Current, accessed 2026-11-02. `PT-RITI`. «as faturas referidas nos números anteriores devem ainda conter o número de identificação fiscal do sujeito passivo do imposto, precedido do prefixo 'PT'»

- [Modelo de formulário / Guia de validação — Ação 19.2.1, Sub-Ação iii (campo 1.2 NIF/NIPC)](https://proderam2020.madeira.gov.pt/images/documentos/Candidaturas/ACAPORAMA/Guia_de_validacao_M19.2.1.iii_bc85f.pdf). Governo Regional da Madeira — PRODERAM 2020. Undated, accessed 2026-07-23. `PT-MADEIRA`. Exact quotation unverified.

- [Pedir o Número de Identificação da Segurança Social (NISS)](https://www.gov.pt/servicos/pedir-o-numero-de-identificacao-da-seguranca-social-niss-). Governo de Portugal (gov.pt) / Instituto da Segurança Social. Current, accessed 2026-07-23. `PT-NISS`. «O Número de Identificação da Segurança Social (NISS) é o número que permite aceder a direitos e cumprir deveres na Segurança Social.»

- [Portugal — Information on Tax Identification Numbers](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/portugal-tin.pdf). Portugal, via the OECD AEOI portal. Accessed 2026-07-23. `PT-OECD`. The sheet refers to a tax identification number in general terms. The legislation above identifies the NIF explicitly.

- **Cartão de Cidadão document number** (`pt-cc-document-number`, related type `Stdnum\PT\Vat`): recognised offline and reported as `unsupported_identifier_class`. Sources (retrieved 2026-10-25): [Lei n.º 7/2007, art. 2.º and 17.º (consolidated)][source-1] — Assembleia da República (Diário da República, read in a browser), latest amendment Lei n.º 19-A/2024; [Validação de Número de Documento do Cartão de Cidadão, versão 1.0][source-2] — Agência para a Modernização Administrativa (AMA), 26 January 2009. The document number of a Portuguese citizen card: the holder's civil identification number, its check digit, a two-character version and a check digit over the whole; it changes with each card and is distinct from the NIF `PT\Vat` models. Lei n.º 7/2007 (consolidated text on diariodarepublica.pt, latest amendment Lei n.º 19-A/2024): «Artigo 17.º Número de documento e número de versão do cartão de cidadão 1 - A cada cartão de cidadão é atribuído um número de documento, constituído por três caracteres, sendo dois alfanuméricos e um dígito de controlo, antecedidos pelo número de identificação civil do respectivo titular.» The Agência para a Modernização Administrativa, *Validação de Número de Documento do Cartão de Cidadão* (versão 1.0, 26 January 2009), gives the format, «O número de documento é constituído por 4 elementos distintos, sendo que se encontra visível na parte frontal do Cartão de Cidadão. Formato: DDDDDDDD C AAT Onde: D- Número de Identificação Civil [0.. 9] C – Check Digit do Número de Identificação Civil [0.. 9] A – Versão [A.. Z, 0.. 9] T – Check Digit Número de Documento [0.. 9]», and the check, «1. Efectuando uma contagem da direita para a esquerda do número de documento, duplicar o valor de cada 2º elemento, sendo que as letras deverão ser substituídas de acordo com a tabela de conversão presente neste documento; 2. No caso do resultado da duplicação ser igual ou superior a 10, subtrair 9 ao seu valor; 3. Somar a totalidade dos valores obtidos; 4. Ao valor obtido, deve-se calcular o resto da sua divisão por 10, sendo que se esse valor for 0 o número de documento é válido.», with letters converted A=10 to Z=35; its worked example, «Como exemplo, e usando o número de documento 00000000 0 ZZ4», is valid by that check. `PT\Vat` refused it as `InvalidFormat` (a letter in the version) or `InvalidLength` (an all-digit version), indistinguishable from a typo. The matcher normalises as `PT\Vat` does (`VatSeparators`, optional `PT`) and claims nine digits, two characters from A–Z and 0–9 and a digit, the twelve passing AMA's check. It cannot claim a valid NIF, by construction: twelve characters against nine, consulted only at the format and length rejections. RESIDUAL: (a) the matcher does not verify the civil number’s own check digit C; (b) the whole-number check lets 1 in 10 strings of the shape through; (c) issued-example cannot be run: no public existence oracle. The independent document validator is now available as `pt.citizen_card`. The VAT neighbour retains its original broader separator and prefix recognition. [Portuguese Cartão de Cidadão document number](pt.md#pt-citizen-card-provenance)
- **civil identification number** (`pt-nic`, related type `Stdnum\PT\Vat`): declared, not recognised offline. Sources (retrieved 2026-10-25): [Lei n.º 7/2007, art. 2.º (consolidated)][source-1] — Assembleia da República (Diário da República, read in a browser), latest amendment Lei n.º 19-A/2024; [Validação de Número de Documento do Cartão de Cidadão, versão 1.0][source-2] — Agência para a Modernização Administrativa (AMA), 26 January 2009. The civil identification number of a Portuguese citizen — distinct from the NIF `PT\Vat` models, and the first part of the citizen card's document number (`pt-cc-document-number`). Lei n.º 7/2007 art. 2.º: «Artigo 2.º Definição O cartão de cidadão é um documento autêntico que contém os dados de cada cidadão relevantes para a sua identificação e inclui o número de identificação civil, o número de identificação fiscal, o número de utente dos serviços de saúde e o número de identificação da segurança social.» AMA's validation note gives its width inside the document number: «D- Número de Identificação Civil [0.. 9] C – Check Digit do Número de Identificação Civil [0.. 9]» `PT\Vat` refuses eight digits as `InvalidLength`. The library provides no `matches` predicate for this field. Adding the civil check digit gives nine digits, so width alone cannot distinguish the result from a NIF. See the [civil check used in test fixtures](#pt-citizen-card-provenance).
- **social-security identification number (NISS)** (`pt-niss`, related type `Stdnum\PT\Vat`): declared, not recognised offline. Sources (retrieved 2026-10-25): [Portaria n.º 1483/2004, de 23 de dezembro](https://files.diariodarepublica.pt/1s/2004/12/299b00/72987300.pdf) — Ministério da Segurança Social, da Família e da Criança (Diário da República I-B n.º 299), 2004-12-23, in force. The number of the social-security system — distinct from the NIF `PT\Vat` models. Portaria n.º 1483/2004 (Diário da República I-B n.º 299, 2004-12-23; in force): «5.o O número de identificação de segurança social é constituído por 11 dígitos, sendo iniciado pelos n.os 1 ou 2, consoante se trate, respectivamente, de pessoa singular ou de pessoa colectiva.» `PT\Vat` refuses eleven digits as `InvalidLength`. No `matches` predicate: eleven digits with a first digit of 1 or 2 is the whole of the published shape, with no check digit, so every such string would be claimed, a mistyped NIF included (a natural person's NIF begins with 1 to 4).
- **SNS user number** (`pt-sns-utente`, related type `Stdnum\PT\Vat`): declared, not recognised offline. Sources (retrieved 2026-10-25): [Portaria n.º 981/95, de 16 de agosto](https://diariodarepublica.pt/dr/detalhe/portaria/981-1995-477871) — Ministério da Saúde (Diário da República I-B n.º 188, read in a browser), 1995-08-16, in force. The user number of the Serviço Nacional de Saúde. Portaria n.º 981/95 (Diário da República I-B n.º 188, 1995-08-16; in force; read on diariodarepublica.pt): «4.º O número de identificação do utente a que se refere o n.º 2 do artigo 6.º do Decreto-Lei n.º 198/95, de 29 de Julho, é composto por nove dígitos atribuídos sequencialmente, segundo o algoritmo que considera a diferença entre o n.º 9876543 e o número de utente identificado na região de saúde, sendo que o último é um dígito de controlo, de acordo com a Norma ISO 7064 (MOD 11-2).» No `matches` predicate: it has the NIF's width, and about 1 in 10 values of its shape also passes the NIF's own check digit, so a matcher could sit only at `PT\Vat`'s checksum rejection and would still leave those values accepted as NIFs; the portaria also leaves open which digit carries the regional code and what a MOD 11-2 remainder of 10 becomes.

[source-1]: https://diariodarepublica.pt/dr/legislacao-consolidada/lei/2007-70003493
[source-2]: https://www.autenticacao.gov.pt/documents/20126/0/Valida%C3%A7%C3%A3o%2Bde%2BN%C3%BAmero%2Bde%2BDocumento%2Bdo%2BCart%C3%A3o%2Bde%2BCidad%C3%A3o%2B%281%29.pdf/7d5745ba-2bcc-e861-3954-bafe9f7591a0?t=1658411665319
[source-3]: https://files.diariodarepublica.pt/1s/2013/01/01900/0054200548.pdf
[source-4]: https://diariodarepublica.pt/dr/legislacao-consolidada/decreto-lei/2013-108043706
