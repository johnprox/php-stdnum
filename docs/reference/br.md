# Brazil

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Related identifiers in the Americas and Australia](../guide/americas-and-australia.md)

- [Brazilian CNPJ, numeric and alphanumeric](#br-cnpj-provenance)
- [Brazilian CPF: structure, controls and synthetic generation](#br-cpf-provenance)
- [Brazilian Código de Endereçamento Postal](#br-cep-provenance)
- [Brazilian passport numbers: qualified Federal Police representation](#br-passport-provenance)
- [Brazilian social registration number (NIS/PIS/PASEP/NIT)](#br-nis-provenance)

<a id="br-cnpj-provenance"></a>

## Brazilian CNPJ, numeric and alphanumeric

`br.cnpj` · `Stdnum\BR\Cnpj`

- **Register identity and Company purpose.** SOURCED. [IN RFB2.119/2022, consolidated](https://normas.receita.fazenda.gov.br/sijut2consulta/link.action?idAto=127567), arts 1–5, names “Cadastro Nacional da Pessoa Jurídica (CNPJ)”; art 2 covers entrepreneurs, legal persons, equivalents and other entities. Company does not assert incorporation or a particular holder.

- **General taxpayer purpose / Tax facet.** SOURCED jurisdiction statement. [Brazil jurisdiction TIN sheet hosted by OECD](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/brazil-tin.pdf), p1, expressly names “Cadastro Nacional da Pessoa Jurídica – CNPJ” and describes entities “of relevance for the tax administration”, citing IN RFB2.119/2022. It supplies purpose, not the post-2026 alphanumeric algorithm.

- **Natural-person possibility / Person facet.** SOURCED possibility. [RFB IN 2.119 AnnexVIII, registration table](https://www.gov.br/receitafederal/pt-br/assuntos/orientacao-tributaria/cadastros/cnpj/tabelas-utilizadas-pelo-programa-cnpj/anexo_viii_in_rfb_20119_2022.pdf), p5 item 1.1.61, explicitly includes “Produtor Rural (Pessoa Física): NJ 412-0.” [RFB e-BEF manual](https://www.gov.br/receitafederal/pt-br/assuntos/orientacao-tributaria/cadastros/cnpj/Manual_eBEF_V02_rev060426.pdf), version 2.0, April 2026, p7, identifies the existing national-register group 401-4..412-0 as Pessoas Físicas. This is a class-level possibility with no offline holder discriminator, not a claim every CNPJ belongs to a person.

- **Current alphanumeric basis and fourteen positions.** SOURCED. [IN RFB2.229/2024](https://normas.receita.fazenda.gov.br/sijut2consulta/link.action?idAto=141102),15 October 2024, published 16 October, rectified 25 October, adds art 2 sole paragraph and AnnexXV to IN 2.119. The current consolidated record also lists amendments 2.290/2025,2.333/2026,2.340/2026 and 2.345/2026. Its structural paragraph and AnnexXV remain the alphanumeric basis.

- **Root 8, establishment 4, decimal controls 2, both body domains.** SOURCED. [Consolidated AnnexXV](https://normas.receita.fazenda.gov.br/sijut2consulta/anexoOutros.action?idArquivoBinario=76192), comparison table, expressly says positions 9–12 are alphanumeric in the new form. The [amending-act attachment 76204](https://normas.receita.fazenda.gov.br/sijut2consulta/anexoOutros.action?idArquivoBinario=76204) presents both columns: numeric establishment positions for the legacy format and alphanumeric establishment positions for the new format. A search excerpt showing only the legacy cell is not a restriction on the new format.

- **ASCII-48, both weight sequences, two exceptional remainders, construction 12.ABC.345/01DE-35.** SOURCED. [RFB-hosted SERPRO manual](https://www.gov.br/receitafederal/pt-br/centrais-de-conteudo/publicacoes/documentos-tecnicos/cnpj/manual-dv-cnpj.pdf), pp3–4: “O CNPJ alfanumérico é composto por doze caracteres alfanuméricos e dois dígitos verificadores numéricos.” Its worked sums 459 and 424 give controls 3 and 5. [Official technical index](https://www.gov.br/receitafederal/pt-br/centrais-de-conteudo/publicacoes/documentos-tecnicos/cnpj), published 5 November 2024, updated 11 July 2025, identifies its subject as CNPJ DV computation.

- **Uppercase domain, printing, significant zeros, coexistence and numeric illustration.** SOURCED. [RFB CNPJ alfanumérico FAQ](https://www.gov.br/receitafederal/pt-br/centrais-de-conteudo/publicacoes/perguntas-e-respostas/cnpj/cnpj-alfanumerico.pdf), questions 1–2,6–7,14–15,17–18,21,23. Explicitly permits uppercaseA–Z and decimal 0–9, retains existing numbers, permits mixed root/order variants and leading zeros, and gives 12.345.678/0001-95 as an illustration. Its publication date is not asserted from PDF metadata.

- **Zero-value rejection and case validation.** SOURCED technical reference. [RFB reference-code ZIP](https://www.gov.br/receitafederal/pt-br/centrais-de-conteudo/publicacoes/documentos-tecnicos/cnpj/codigos-cnpj.zip), technical-index revision 5 November 2024. JavaScript/TypeScript/Java validators explicitly reject the all-zero full value and require uppercase letters. They do not reject all repeated nonzero bodies. Reference code was read/executed as a development cross-check, never vendored, linked or transcribed into the runtime.

- **Actual issued first alphanumeric specimen, numeric continuity.** SOURCED. [RFB announcement 31 July 2026](https://www.gov.br/receitafederal/pt-br/assuntos/noticias/2026/julho/receita-federal-gera-o-primeiro-cnpj-em-formato-alfanumerico), names the first issued CNPJ as 00.000.000/E08G-12, confirms preexisting numbers stay valid and says new registrations may still be numeric.

- **Bounded whitespace tolerance and exact-envelope parser policy.** Documented library policy. Library presentation policy; the official Java reference trims boundaries, while supplied language examples differ in punctuation tolerance. This implementation recognizes the published printed form exactly, without treating arbitrary punctuation removal as an authority rule.

Natural-person CNPJ registration already appears in the sourced register tables;
it is not inferred solely from a future reform announcement. Separately, the
[RFB 22 July 2026 notice](https://www.gov.br/receitafederal/pt-br/assuntos/noticias/emissao-do-cnpj-e-de-documentos-fiscais-por-pessoas-fisicas-contribuintes-da-cbs-comecara-em-1o-de-janeiro-de-2027)
says Decreto 13.075/2026 deferred the new CBS natural-person CNPJ/document
obligations to 1 January 2027. The broader reform schedule does not eliminate the
existing Person possibility or add any value-level status inference here.

AnnexXV §5.2.1 prose describes increasing weights from left to right, while its
worked diagram prints the actual 5,4,3,2,9,8,7,6,5,4,3, 2 chain. The unambiguous
SERPRO manual specifies 2–9 from right to left, and the official reference code
and both independently published worked sums agree with that orientation.
The implementation follows those explicit technical instructions; it does not
repeat the annex's prose orientation as an independent algorithm.

The independently built native fixture has 560 constructions: official specimens,
all 121 paired remainders, every nonzero digit/A–Z in every body position,
leading-zero and repeated-body boundaries. The builder selects controls through
modular congruences rather than the production complement calculation.
The separate PHP reference predicate uses a literal mapping table and complete
control equations. Frozen 140 seed expectations cover both generation domains and
signed/uint32 boundaries; runtime Faker acceptance is not their oracle. RFB's
JavaScript reference was independently discriminated with published positives,
a changed control, lowercase and all-zero negatives, then agreed on all 560
native constructions. This is a development comparison, not an existence oracle.

The single RFB-announced issued alphanumeric number provides bounded reality
evidence for the root/establishment domains and controls. Technical examples and
synthetic numbers establish local structure and arithmetic, not registration.
No Receita query, complete issued corpus, allocation census, personal/company
dataset or universal false-negative claim is made. A valid result cannot prove
assignment, existence, active status, headquarters/branch status, identity,
authorization or fiscal standing. An unassigned checksum-valid value can pass;
that exposure is inherent to a local structural validator.

CPF is separately registered as `br.cpf`; no generic Brazilian VAT/TIN alias or
dispatcher is introduced. The CPF fiscal region field is discussed below. No demographic,
residence, registration status or holder inference follows.

<a id="br-cpf-provenance"></a>

## Brazilian CPF: structure, controls and synthetic generation

`br.cpf` · `Stdnum\BR\Cpf`

**Encoded fields.** [Receita Federal’s CPF guide](https://www.gov.br/receitafederal/pt-br/assuntos/educacao-fiscal/educacao-fiscal/publicacoes/folhetos/cpf.pdf) associates “O nono dígito do seu CPF” with the “Região Fiscal do endereço informado no cadastramento inicial”. `fiscalRegionCode(): string` reads this ninth digit. It cannot establish current residence, place of birth or a current tax office. The original `getBody()` and `getCheckDigits()` retain all nine and two digits respectively.

- **CPF identity, Person and Tax purposes.** **SOURCED**: IN 2.172, articles 1/4, and Brazil's jurisdiction-supplied TIN description. A purpose is not a holder/status inference.

- **Eleven ASCII digits, nine body positions and two controls.** **SOURCED**: RFB CPF field/`REGRA_VALIDA_CPF` and public-form numeric width.

- **Both weight orientations and exceptional remainders.** **SOURCED**: RFB e-Financeira ascending equations; descending implementation is mathematically equivalent and corroborated by the RFB static script.

- **Complete printed grouping.** **SOURCED**: RFB `FG_FormatarCPF`; outer ASCII whitespace and strict complete-envelope acceptance are library policy.

- **All-identical digit exclusion.** **CORROBORATED**, `br-cpf-repeated-digits`: SIRC and DATASUS CPF-specific rules. The RFB public script explicitly bans zero only; an issuer formation rule enumerating all ten repeated strings was not established. This strictness excludes ten checksum-valid strings; missing issuer confirmation and missing personal reality test remain open risks.

- **Faker domain and distribution.** Structural, synthetic library policy over nonrepeated decimal bodies. No guaranteed nonassignment, reservation, uniqueness, fictional holder, or match to issuer allocation frequency. A generated number may coincide with an assigned CPF.

- **Privacy.** First/last digit mask, generic typed error messages, and `SensitiveParameter` on input-bearing entrypoints/helpers. String conversion and JSON return canonical text. Select the masked format for display.

No registration/status lookup or real-person corpus is used. Published arithmetic
specimens qualify the equations, not all real issued numbers. Because CPF is a
personal identifier with no permitted public existence oracle here, **the missing
reality test is an open risk**. Structural success certifies no
holder, registration, tax compliance, citizenship, residence, location, birth
date or sex. CNPJ is a separate company-register identity and algorithm; neither
identifier is added as a generic VAT or tax-dispatch alias.

- [RFB IN 2.172/2024, consolidated record](https://normas.receita.fazenda.gov.br/sijut2consulta/link.action?idAto=135611):
  “Esta Instrução Normativa dispõe sobre o Cadastro de Pessoas Físicas - CPF”.
  Article 1 identifies the RFB register and its unique NI-CPF; article 4 covers
  mandatory enrolment, including taxpayers. The authority's indexed consolidated
  record was marked *Vigente*, with amendments by Portaria Cocad 67/2024 and
  IN 2.236/2024, 2.270/2025, 2.293/2025 and 2.304/2025. Direct consolidated HTML
  retrieval reset the connection; the searchable authority record supplied its
  identity, status and amendment history. None is used to invent arithmetic.
- [RFB e-Financeira, download 7959](https://sped.rfb.gov.br/arquivo/download/7959),
  **Anexo IV, version 2.1.1, April 2026**, approved by ADE Cofis 9 of 22 April 2026,
  page 13, `REGRA_VALIDA_CPF`: “O dígito verificador do CPF é baseado no cálculo
  do módulo 11”. It names CPF, specifies the two final controls, and prints
  `280012389-38` as an arithmetic illustration. The supplied HTTPS endpoint timed
  out; the same RFB public HTTP download resolved to its 15-page official PDF.
  Its page 13 was checked visually against the text extraction, including both
  complete arithmetic rows. The document's CNPJ rules are not CPF rules.
- [RFB CPF public-form script](https://servicos.receita.fazenda.gov.br/Servicos/CPF/ConsultaSituacao/funcoes03.js),
  read as a public static asset only: `TestaCPF` corroborates descending weights,
  zero rejection and both controls; `FG_FormatarCPF` prints the three-three-three
  body and two controls. No CPF, birth date or registration request was sent.
- [SIRC: analysis of irregular CPFs](https://www.sirc.gov.br/guias/guias-e-tutoriais-complementares-sirc/acompanhamentos-sirc/tutorial-para-a-analise-de-cpfs-irregulares/)
  explicitly lists “Dígitos repetidos” separately from checksum and registration
  failures. [DATASUS PIX/PDQ integration specification](https://datasus.saude.gov.br/wp-content/uploads/2019/12/Especificac%CC%A7a%CC%83o-Te%CC%81cnica-para-Integrac%CC%A7a%CC%83o-PIX-PDQ-com-o-Carta%CC%83o-Nacional-de-Sa%C3%BAde.pdf),
  the CPF field's RN013 rule, excludes identical digits in all positions even
  when the RFB arithmetic passes. These are federal application authorities,
  rather than a published issuer allocation specification.
- [Brazil's jurisdiction-supplied OECD TIN sheet](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/brazil-tin.pdf),
  section I, identifies CPF as the individual TIN. Its older legal citation is
  superseded by IN 2.172; the sheet corroborates identity/purpose, and supplies
  no additional rejecting rule.

<a id="br-cep-provenance"></a>

## Brazilian Código de Endereçamento Postal

`br.cep` · `Stdnum\BR\Cep`

`br.cep` represents the destination CEP maintained by Correios. The addressing guide identifies CEP as “um conjunto numérico de oito dígitos”. The UPU names the “Postcode”, places a dash between positions 5 and 6 and expressly rules out dots. It prints 85070-200 in Guarapuava. Correios also gives 01311-000, demonstrating significant initial zeros. **SOURCED** for eight decimal positions, the 5–3 printed spelling and the compact eight-character CEP used in the label’s barcode field. [Correios, addressing and label fields](https://www.correios.com.br/enviar/precisa-de-ajuda/guia-de-enderecamento/guia-de-enderecamento) · [UPU, Brazil](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/braEn.pdf)

**Boundaries.** The original five-digit CEP, introduced in 1971, gave way to the eight-digit CEP in May 1992. Historical five-digit inputs are outside the current contract. The additional check digit, house-number complement and origin CEP in the operator’s barcode specification are independent fields. The parser imposes no destination membership or suffix-assignment check. The lexical Faker draws once from 01000000 through 99999999, preserving eight positions. This constructive subset reflects the origin/destination range in a Correios service bulletin. A service range alone would not justify refusing other structurally correct numbers. [Municipal legislative record, CEP history](https://sapl.camarabento.rs.gov.br/media/sapl/public/materialegislativa/2014/7740/7740_texto_integral.pdf) · [Correios, destination CEP and separate check fields](https://www.correios.com.br/enviar/precisa-de-ajuda/guia-de-enderecamento/guia-de-enderecamento) · [Correios, service ranges](https://www.correios.com.br/central-de-informacoes/boletim-aos-clientes/comunicacao-de-caso-fortuito-forca-maior-1)

<a id="br-passport-provenance"></a>

## Brazilian passport numbers: qualified Federal Police representation

`br.passport` · `Stdnum\BR\Passport`

This profile covers **PARTIAL** country/history/class scope.
`Stdnum\BR\Passport` accepts exactly two uppercase ASCII letters followed by
six decimal digits. Letters and zeros are preserved. This is a FORMAT_ONLY
sensitive document-number representation with Document and Person facets.
There is no national checksum or inferred series allocation.

Successful parsing proves only membership of the qualified lexical envelope.
It establishes no authenticity, issuance, ownership, identity, nonassignment,
uniqueness, expiry, nationality, registration or travel eligibility. A national
number is distinct from an MRZ field with its separate ICAO check digit.

The sources below were accessed on 13 November 2026. No personal passport
dataset, holder search, government number lookup or document submission was used.

1. **Field identity, order and width — SOURCED.** Polícia Federal,
   [Federal Police passport-number FAQ](https://www.gov.br/pf/pt-br/assuntos/passaporte/ajuda/duvidas_/caderneta/caderneta-numero-onde-fica-e),
   published 5 June 2021 and updated 29 January 2024, identifies the national
   number's printed field as “Passaporte nº”. It states: “Ele é composto por
   duas letras - chamadas de "série", e por seis dígitos subsequentes.” Its
   expressly illustrative “Passaporte CS265436” confirms field identity and
   positional interpretation. This is the Federal Police's own passport
   guidance, not an RG, CPF, application/protocol reference or foreign
   passport rule. It also explains that Brazil has no Passport Book Number.

2. **Alphabet and lexical envelope — CORROBORATED representation, UNSOURCED
   allocation residual (`br-passport-alphabet-allocation`).** The named illustration uses uppercase Latin letters
   and decimal digits. The two-letter/six-digit order is explicit; a complete
   allocation table or exhaustive alphabet was not established by this FAQ,
   the Federal Police's related booklet guidance or the reviewed official
   history metadata. A–Z and 0–9 are therefore the accepted representation
   envelope, without an invented ban on I/O or a claim that every prefix is
   assigned. The accepted 676,000,000 strings include zero serials and
   combinations not known to be allocated. This deliberate acceptance avoids
   an unsupported restriction and leaves a visible false-positive exposure.
   Uppercase exact input is a library representation policy; lowercase is not
   evidence that the text names a different holder.

3. **Current applicability and history — bounded, no date guard.** The live
   issuer FAQ is current guidance and supplies no issue-date cutoff for its
   formation statement. The Council's
   [PRADO BRA-AO-01001](https://www.consilium.europa.eu/prado/en/BRA-AO-01001/index.html)
   names an ordinary Brazilian passport model first issued approximately
   1 January 2000 (record generated 1 July 2021). This is official expert
   history context, not an exhaustive formation law. No additional grammar
   is inferred from a single historical specimen or from an approximate
   first-issue date. The reviewed sources do not qualify complete archival,
   diplomatic, service, emergency, laissez-passer or other travel-document
   families. Such coverage remains blocked pending identifier-specific
   evidence; rejection outside this API's envelope does not assert that a
   historical number was never issued. No clock or inferred expiry disables
   the qualified family.

4. **Number belongs to the document — SOURCED context.** The same Federal
   Police FAQ explains that a fresh passport receives a different number,
   generated during booklet personalization by Casa da Moeda. It cannot be
   treated as a permanent holder identifier. The implementation exposes no
   document-class, holder, birth-date, office, issue-year or expiry inference.

5. **Representation and security — established passport API policy.** Only
   the bare exact string is accepted: no trimming, separator stripping, case
   conversion, Unicode folding or OCR correction. Input bound precedes
   alphabet, width and position checks. String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence.

No personal issuance lookup or population-wide check was available. Issued numbers outside the documented profile may be rejected.

**Generation**

The Faker emits a **LEXICAL_ONLY** subset: two uppercase ASCII letters followed
by six digits, using two letter draws then six digit draws from the existing
portable RNG. It depends on the explicit formation statement rather than only
on acceptance by this validator. Explicit seeds leave global MT untouched; a
null seed takes the established single global seed draw. The optional clock
is ignored. This is lexical synthetic generation, without prefix-allocation,
fictional-holder, reservation, nonassignment, uniqueness or authenticity
assurances. Generated text can coincide with a real number. The lexical
envelope's size is not a claim of complete finite-seed reachability.

**Comparison and ICAO boundary.**

The digest-verified stdnum-js 1.16.0 archive, pinned commit
`c9b0b954ba054297733b887f875b4fefd9f8b38b`, contains `src/br/passport.ts`
with the same two-letter/six-digit envelope. Its Wikipedia, PRADO and library
references are comparison context, not an issuer's allocation law. It cleans
selected separators, while this API preserves established exact-input passport
semantics. No code or algorithm is transcribed from an LGPL project.

The validator does not append or enforce an ICAO control digit. MRZ parsing
remains the existing [`TravelDocument\Td3`](travel-and-post.md#td3-passport-machine-readable-zones) contract; its source and
shared core remain unchanged.

<a id="br-nis-provenance"></a>

## Brazilian social registration number (NIS/PIS/PASEP/NIT)

`br.nis` · `Stdnum\BR\Nis`

Eleven decimal digits, compact or formatted XXX.XXXXX.XX-X. All zeros denote a missing registration.

**Generation.** Ten-digit PIS bodies in the 1060000000–1069999999 series with the CAIXA check digit.

**PARTIAL, with a PIS construction profile.** INSS names NIT, PIS, Pasep and NIS as sources for the individual's CNIS registration. CAIXA administers NIS and PIS. It explains that the latter two are “nomenclaturas diferentes para o mesmo número”. Banco do Brasil administers Pasep, and INSS assigns NIT. The Registry exposes a single personal-number contract for the shared registration field. It cannot identify which institution originally assigned a number. CPF has a separate register and can serve as an alternative lookup key. [INSS registration](https://www.gov.br/inss/pt-br/direitos-e-deveres/inscricao-e-contribuicao/inscricao), [CAIXA NIS FAQ](https://www.caixa.gov.br/servicos/nis/perguntas-frequentes/Paginas/default.aspx)

- **Common representation.** **SOURCED.** DATAPREV's RV_03 identifies the field as “Número do PIS/PASEP/NIT” and gives “onze caracteres numéricos, no formato XXX.XXXXX.XX-X”. Compact input and that exact presentation preserve all eleven ASCII digits. CAIXA treats a zero-filled FGTS field as a missing registration and requests a valid number. DATAPREV also disallows identical digits in its SIPREV receiving system. The all-zero sentinel fails. A universal ban on the other repeated sequences is **UNSOURCED** across origins. Separators in other positions fail this bounded grammar. [DATAPREV, SIPREV Gestão, RV_03](https://www.gov.br/previdencia/pt-br/outros/imagens/2015/07/rgrva_RegrasValidacao.pdf), [CAIXA, Caderno do Agente Financeiro, field 05][source-1].

- **Terminal control.** **SOURCED** for CAIXA's documented PIS/PASEP profile. Its “CÁLCULO DE DV DE PIS/PASEP” assigns right-to-left weights 2 through 9 cyclically to the ten body digits. Reduce the sum modulo 11. With remainder zero, the control is zero. For remainder one the instruction says “número de inscrição é inválido”. Otherwise the control is eleven minus the remainder. The adjacent active/inactive account equations identify FGTS employer/employee accounts. [CAIXA, pp. 25–26][source-1].

- **Historical exception and cross-origin arithmetic.** **SOURCED.** The interinstitutional report's §5.1 identifies old 110 rural-employer NITs issued with invalid controls and later renumbered into 118. It also records duplicated assignment and renumbering in earlier series. INSS confirmed a decimal mod-11 NIT control in its response to CMRI, which assigns responsibility for PIS and Pasep formation rules to their own administrators. The nine-digit body equation printed earlier in that decision belongs to the separate benefit number. A universal cross-origin rejection rule for every period is **UNSOURCED**. Every eleven-digit string except the all-zero sentinel passes the shared validator. A mistyped terminal digit can therefore pass. [MDS/INSS working group, 2018, §5.1](https://aplicacoes.mds.gov.br/sagirmps/ferramentas/docs/Relat%C3%B3rio%20Final%20-%20GTI%20Benef%C3%ADcios.pdf), [CMRI decision 185/2022, pp. 1–2](https://www.gov.br/casacivil/pt-br/assuntos/colegiados/comissao-mista-de-reavaliacao-de-informacoes-cmri/decisoes-de-recurso-de-4a-instancia/2022/decisao-185-2022-nup-03005-187594-2022-16.pdf).

- **Reuse, links and registration status.** **SOURCED.** On a change of professional category INSS reuses an existing registration. Current Portaria 990, arts. 3 and 21, also allows an automatic CNIS link using a new NIT. eSocial describes linked accounts, including a 2016 erroneous-link case with continuing use of an active BB Pasep. Distinct registrations can exist for one person. A syntactically valid number gives no evidence of active registration, entitlement or uniqueness. [Portaria DIRBEN/INSS 990, consolidated text](https://portalin.inss.gov.br/portaria990), [eSocial, FAQ 98](https://www.gov.br/esocial/pt-br/empresas/perguntas-frequentes/perguntas-frequentes-producao-empresas-e-ambiente-de-testes/).

The **SOURCED** generator domain uses ten-digit bodies from 1060000000 through 1069999999, a range the interinstitutional report identifies as reserved for registering workers in PIS. The same report documents historical overlap with rural employers, so the prefix cannot establish an actual holder or issuing institution. Draw one zero-padded seven-digit suffix per attempt and apply CAIXA's equation, redrawing a body whose remainder is one. Fixtures cover every admitted remainder, redraws, and historic 110 values. Generated numbers can collide with assigned numbers. [MDS/INSS, §5.1](https://aplicacoes.mds.gov.br/sagirmps/ferramentas/docs/Relat%C3%B3rio%20Final%20-%20GTI%20Benef%C3%ADcios.pdf), [CAIXA worked calculation][source-1]

String conversion and JSON return canonical text. Select the masked format for display. Tests use synthetic values and CAIXA's published worked example. No social-security, employment, benefits or personal database was queried. Without an individual reality oracle, completeness of historical acceptance and claims about assignment or nonassignment remain unverified.

[source-1]: https://www.caixa.gov.br/Downloads/fgts-conectividade-social/CADERNO_AGENTE_FINANCEIRO_V_016_05_04_2024.pdf
