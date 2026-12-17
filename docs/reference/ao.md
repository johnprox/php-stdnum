# Angola

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Angolan citizen identity card number](#ao-bi-provenance)
- [Angolan decimal tax registration number](#ao-nif-provenance)
- [Angolan ordinary passport number](#ao-passport-provenance)

<a id="ao-bi-provenance"></a>

## Angolan citizen identity card number

`ao.bi` · `Stdnum\AO\Bi`

**BI components.** In the fourteen-character layout of [article 9][source-1],
`getSequenceNumber(): string` returns positions 1–9, preserving all zeros.
`getVersionCode(): string` returns positions 12–13 as supplied, including
accepted alphanumeric forms. `getCheckDigit(): string` returns the last
digit without verifying it. The law leaves the middle pair at 10–11
unexplained. No province, version allocation or date of issue follows.

Fourteen compact characters with nine decimal sequence digits, four uppercase alphanumerics and a terminal decimal control.

**PARTIAL.** The civil identification service issues the Bilhete de Identidade de Cidadão Nacional. Law 3/21, amending Law 4/09 art. 9(1–2), names the assigned document number and specifies its legal use as the Número Único do Cidadão (NUC). The integrated citizen service confirms the BI number is acquired at registration. Presidential Decree 245/21 art. 5(1) uses the citizen's BI for NIF. These roles justify Person, Document and Tax facets for one citizen number. Independently assigned decimal fiscal series remain covered by ao.nif. [Law 3/21, art. 9][source-1] · [SIAC civil identification](https://siac.gov.ao/servico/identificacao-civil/) · [Decree 245/21][source-2]

- **Width, sequence and typography.** **SOURCED.** Law 17/96 art. 7 specifies “um número único de 14 elementos alfanuméricos”. Its enacted card model prints nine decimal sequence positions, two uppercase letters and three digits in a continuous field. Law 4/09 art. 9 later describes a fourteen-character BI with a leading sequence. The 2017 redesign changed arts. 8, 20 and 52. The sequence precedes five named component positions in the 2021 text. Retain nine leading decimal positions, including zeros, and fourteen characters overall. Pre-1996 cards and transitional exceptions have no established complete grammar. [Law 17/96, p. 618 and annex](https://files.lex.ao/assembleia-nacional/1996/lei-n-o-17-96-de-08-de-novembro/download/lei-n-o-17-96-de-08-de-novembro_assembleia-nacional_lex-ao.pdf) · [Law 4/09, art. 9](https://citizenshiprightsafrica.org/wp-content/uploads/2020/03/Angola-Lei-4-09-de-30-de-Junho-Sobre-o-Regime-Jur%C3%ADdico-da-Identifica%C3%A7%C3%A3o-C-e-Emiss%C3%A3o-do-BI.pdf) · [Law 20/17](https://files.lex.ao/assembleia-nacional/2017/lei-n-o-20-17-de-31-de-agosto/download/lei-n-o-20-17-de-31-de-agosto_assembleia-nacional_lex-ao.pdf).

- **Middle pair and version.** **SOURCED** for the separation of two alphanumeric characters and two version positions. The statute describes “dois alfanuméricos, dois correspondentes à versão”. The historical model demonstrates decimal version positions. **UNSOURCED** for mandatory letters in the pair, a current province whitelist, strictly numeric versions across all designs or a table of allocated versions. Accept uppercase ASCII letters and digits in these four places. This accepts some unassigned combinations while preserving the printed historical family. [Law 3/21, art. 9(1)][source-1].

- **Terminal control.** **SOURCED** for one final decimal digit (“um dígito de controlo”). **UNSOURCED** for its arithmetic, exceptions or a reserved test space in the cited laws and civil service guidance. Accept every terminal digit. Erroneous checks and obsolete versions can pass. [Law 3/21, art. 9][source-1] · [SIAC](https://siac.gov.ao/servico/identificacao-civil/).

The 1996 law's model independently illustrates the bare field. Tests use synthetic values. No holder or tax-register query was made. Issuance, tax registration and all-generation coverage remain unverified. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.**

Angolan BI with nine decimal sequence positions, two uppercase letters, two decimal version positions and one opaque control digit. Draw 0–999999999 padded to nine, then two A–Z offsets 0–25, then 0–99 padded to two, then 0–9. The library restricts the middle pair to letters and the version to digits. It assigns no province, version or check relation. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="ao-nif-provenance"></a>

## Angolan decimal tax registration number

`ao.nif` · `Stdnum\AO\Nif`

**PARTIAL.** The Administração Geral Tributária (AGT) assigns the Número de Identificação Fiscal. Article 5(3) of Presidential Decree 245/21 says “O NIF das pessoas colectivas e entidades equiparadas é composto por uma numeração sequencial atribuída pela AGT.” Article 5(2) also assigns sequences to foreign persons, resident or otherwise. Article 5(1) uses the national citizen’s existing Bilhete de Identidade number. Registration remains necessary. This contract covers the independently assigned ten-digit profile of the NIF. The supported holder classes include organisations and the historical personally assigned trade series. The citizen BI route and foreign-person series with undetermined width remain outside its qualification. Tax is primary, with Company and Person facets. [Decree 245/21, arts. 4–5][source-2]

- **Width and representation.** **SOURCED** for the documented decimal series. AGT’s June 2019 registration bulletin identifies the corporate NIF as “composto por 10 dígitos” and describes both the former type 7 and replacement type 5. AGT’s public guide prints a compact ten-digit example in the corporate NIF field. Ten ASCII digits are accepted, with zeros preserved. AGT’s published tax-regime list independently identifies Luanda's public water company EPAL by a ten-digit NIF. [AGT registration bulletin, p. 1](https://www.ucm.minfin.gov.ao/cs/groups/public/documents/document/zmlu/nzg5/~edisp/minfin789833.pdf) · [AGT illustrated guide, p. 4](https://portaldocontribuinte.minfin.gov.ao/pdfs/guia-rapido/utilizador/novos-guias/guia-rapido-do-utilizador-consultar-nif-novo-logo.pdf) · [AGT static publication, EPAL row](https://www.ucm.minfin.gov.ao/cs/groups/public/documents/document/aw40/mzk2/~edisp/minfin4396502.pdf).

- **Historical classes.** **SOURCED.** Decree 61/04 art. 4(4) allocated prefix 2, three office digits, five sequence digits and a terminal control to natural persons earning specified commercial or professional income. Arts. 5(4–5) assigned 5 to ordinary legal entities and 7 to a withholding class exempt from industrial tax. The last digit was described as random. The employee route instead incorporated an identity document. Decree 366/17 repealed 61/04 and distinguished the national BI, foreign resident card and separately assigned sequences. AGT allowed corporate 7 and 5 to coexist in June–July 2019, with the converted type 5 effective on 1 August. A historical number still parses after conversion. [Original 61/04, pp. 1812–1813](https://files.lex.ao/conselho-de-ministros/2004/decreto-n-o-61-04-de-28-de-setembro/download/decreto-n-o-61-04-de-28-de-setembro_conselho-de-ministros_lex-ao.pdf) · [366/17, annex art. 5](https://lex.ao/docs/ministerio-das-financas/2017/decreto-executivo-n-o-366-17-de-27-de-julho/) · [AGT conversion bulletin](https://www.ucm.minfin.gov.ao/cs/groups/public/documents/document/zmlu/nzg5/~edisp/minfin789833.pdf).

- **Current scope and limits.** **SOURCED** for independent assignment under 245/21. Its art. 2 repeals 66/11 and 366/17. Decree 87/25 amends suspension and its effects in arts. 13 and 15. **UNSOURCED** for an exhaustive post-2021 prefix table, universal ten-digit width for individuals, foreign-person generation boundaries, or an all-generation checksum. The 2017 resident-card rule does not qualify current foreign-person syntax. Within the ten-digit profile every first and last digit is accepted. Unassigned numbers, erroneous digits and obsolete registrations pass. Different widths, BI spellings and other historical person routes can be valid fiscal identifiers outside this profile. [245/21][source-2] · [87/25, official journal](https://files.lex.ao/presidente-da-republica/2025/decreto-presidencial-n-o-87-25-de-22-de-abril/download/decreto-presidencial-n-o-87-25-de-22-de-abril_presidente-da-republica_lex-ao.pdf) · [AGT registration FAQ](https://portaldocontribuinte.minfin.gov.ao/perguntas-frequentes/cadastro-contribuinte).

The corporate publication supplies a reality check for the ten-digit field. No individual assignment oracle or safely reserved generation range was qualified. Synthetic fixtures exercise historic series, leading zeros and every terminal digit. String conversion and JSON return canonical text. Select the masked format for display. It leaves ownership, registration and tax status unresolved.

The SOURCE_CONSTRAINED Faker fixes the corporate type-5 prefix from AGT’s 2019 registration bulletin. It adds four and five zero-padded decimal positions in that order. The resulting ten-digit NIF represents the documented transition profile. No current issuance, serial allocation or control calculation is asserted.

<a id="ao-passport-provenance"></a>

## Angolan ordinary passport number

`ao.passport` · `Stdnum\AO\Passport`

**PARTIAL / FORMAT_ONLY.** The Serviço de Migração e Estrangeiros (SME) issues
the ordinary passport. The supported visual number is one or two uppercase
ASCII letters followed by seven ASCII digits. Preserve all seven decimal
positions. The historical N series supplies a **LEXICAL_ONLY** Faker.

**Issuing instruments and document models.**

- **32-page book, 2000.** **SOURCED** N and seven digits. Decreto 3/00 art. 7 assigns ordinary issuance to SME. Art. 15, “Características do passaporte ordinário”, specifies “letra «N» e do número composto por sete algarismos”. The gazette's specimen on printed p. 42 shows the matching number N0000000 printed on page one and perforated above it. Articles 8, 10 and 19 describe different document classes. PRADO dates the black 32-page ordinary model approximately to January 2000. [Gazette, pp. 29–31, 42](https://files.lex.ao/conselho-de-ministros/2000/decreto-n-o-3-00-de-14-de-janeiro/download/decreto-n-o-3-00-de-14-de-janeiro_conselho-de-ministros_lex-ao.pdf), [PRADO AGO-AO-01001](https://www.consilium.europa.eu/prado/en/AGO-AO-01001/index.html).

- **Original electronic specification, 2021.** **SOURCED** one letter and seven digits. Lei 22/21 art. 33(1) applies the characteristics of art. 5 to the ordinary book. Art. 5(1) gives “uma letra e sete algarismos” for the upper-margin serial. Art. 5(3) distinguishes the printed document title and serial. Article 5(4) identifies the personal identification number and machine-readable zone separately. Arts. 67 and 69 preserve earlier issues and bring the law into effect 60 days after publication. Lei 3/25 changes eligibility for diplomatic passports. The electronic rollout began in December 2025. The pre-amendment wording cannot establish how many one-letter electronic books actually entered circulation or at which offices. [Lei 22/21](https://files.lex.ao/assembleia-nacional/2021/lei-n-o-22-21-de-18-de-outubro/download/lei-n-o-22-21-de-18-de-outubro_assembleia-nacional_lex-ao.pdf), [Lei 3/25](https://lex.ao/docs/assembleia-nacional/2025/lei-n-o-3-25-de-18-de-marco/), [December rollout](https://ciam.gov.ao/ao/noticia/4725).

- **Amended electronic specification, 2026.** **SOURCED** two letters and seven digits. Art. 4 of Lei 1/26 made the amendment effective on publication, 2 March 2026. Its art. 1 substitutes art. 5(1), “duas letras e sete algarismos”, for the serial perforated in the lower margins. Republished art. 33(1) expressly applies art. 5 to ordinary passports. The US State Department identifies the repeated field on the new book as the “holder’s passport number”. The March SME statement confirms nationwide issuance and the continued validity of earlier books until expiry. The shape shared by other classes cannot identify a passport as ordinary. [Lei 1/26](https://files.lex.ao/assembleia-nacional/2026/lei-n-o-1-26-de-02-de-marco/download/lei-n-o-1-26-de-02-de-marco_assembleia-nacional_lex-ao.pdf), [US receiving authority, Passports & Other Travel Documents](https://travel.state.gov/content/travel/en/us-visas/Visa-Reciprocity-and-Civil-Documents-by-Country/Angola.html), [March SME announcement](https://www.ciam.gov.ao/ao/noticia/4975).

**CORROBORATED** for the uppercase ASCII rendering, contiguous positions and
significant zeros. The statutes specify the letter and decimal counts. The
historical model illustrates their order and rendering. **UNSOURCED** for the
complete ordinary allocation, a national check equation, and pre-2000 widths.
The lexical union admits unallocated serials and can overlap with other classes.
Older or exceptional numbers may fail. No personal-population reality oracle
was used. Case folding, punctuation, a personal ID and the adjacent TD3 control
are outside the contract.

The Faker fixes historical N and makes seven independent decimal draws under
the published ordinary formation and its fictional specimen. Seed 42 yields
`N6486152`. The result carries no issue date, assignment, nonassignment,
uniqueness, authenticity or travel eligibility. String conversion and JSON return canonical text. Select the masked format for display.

[source-1]: https://files.lex.ao/assembleia-nacional/2021/lei-n-o-3-21-de-25-de-janeiro/download/lei-n-o-3-21-de-25-de-janeiro_assembleia-nacional_lex-ao.pdf
[source-2]: https://www.ucm.minfin.gov.ao/cs/groups/public/documents/document/aw40/nty4/~edisp/minfin4568486.pdf
