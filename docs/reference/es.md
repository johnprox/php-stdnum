# Spain

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Código Universal del Punto de Suministro](#es-cups-provenance)
- [DNI / NIE](#es-dni-nie-provenance)
- [Spanish VAT (NIF)](#es-nif-provenance)
- [Spanish cadastral property reference](#es-referencia-catastral-provenance)
- [Spanish Código Cuenta Cliente](#es-ccc-provenance)
- [Spanish código postal](#es-postal-code-provenance)
- [Spanish excise activity and establishment code](#es-cae-provenance)
- [Spanish passport booklet numbers: qualified current-era and historical representations](#es-passport-provenance)
- [Spanish Social Security number (NSS/NAF)](#es-nss-provenance)
- [Related excise and supply-point fields](#related-excise-and-supply-point-fields)

<a id="es-cups-provenance"></a>

## Código Universal del Punto de Suministro

`es.cups` · `Stdnum\ES\Cups`

**Supply-point fields.** `distributorCode(): string` reads the four digits
at assignment. `supplyPointNumber(): string` returns the twelve point digits
within that namespace. `controlLetters(): string` gives the next two letters
as supplied, folded to uppercase. `extension(): ?string` returns both final
characters in canonical case or null for a 20-character code. The grouping
in [P.O. 10.8 §4.2][source-1] is “LL DDDD CCCC CCCC CCCC EE NT”.
The [CNMC guide, p. 2](https://www.cnmc.es/sites/default/files/editor_contenidos/Energia/Consumidores/3.1.%20El%20CUPS.pdf)
covers both electricity and gas.

Under [P.O. 10.8 §4.2][source-1], `pointIndex(): ?string` reads the N digit
and `roleCode(): ?string` reads T. Both require a decimal digit followed
by F, P, R, C, X, Y or Z. They return `null` for any other extension or
none. This is a syntax check. The electricity meanings (boundary point,
principal, redundant or check meter, and X/Y/Z recorders) apply only if
the caller independently knows the supply is electrical.

For example, `Cups::parse('es 0023 0001 2347 0010 mf 9 z')->extension()`
returns `'9Z'`. Neither field access nor the presence of an extension
determines the sector or the current distributor. Select the electricity
profile at parse time to check its control letters and permitted extensions.

The default profile accepts electricity and gas supply points. When the sector is known, the electricity profile checks the control letters.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\ES\Cups;
use Stdnum\ES\CupsProfile;
use Stdnum\GenericInvalidReason;

// Synthetic point with incorrect control letters.
$supplyPoint = 'ES0987543210987654AA';
$reason = Cups::check($supplyPoint, profile: CupsProfile::Electricity);
var_dump($reason === GenericInvalidReason::InvalidChecksum); // bool(true)
```

**PARTIAL.** The Spanish regulator names the field “Código Universal del Punto de Suministro” and calls it a “clave de 20 o 22 dígitos alfanuméricos”. Distributors assign separate codes to gas and electricity delivery points, including those at the same premises. The Object facet identifies the point. A customer, supply contract or meter can change. [CNMC, El CUPS](https://www.cnmc.es/sites/default/files/editor_contenidos/Energia/Consumidores/3.1.%20El%20CUPS.pdf), [CNMC gas consumer guide](https://www.cnmc.es/facil-para-ti/que-hace-la-cnmc-para-consumidores/consumidores-gas)

- **ES, distributor and supply point.** **SOURCED.** The canonical representation starts with ES, four decimal distributor digits, twelve decimal point digits and two letters. Fixed-position zeros survive. Input accepts contiguous text or the groups of the official examples, separated by single ASCII spaces. ASCII case folds to uppercase. Unknown distributor allocations pass. Requiring the current distributor's prefix could reject a point transferred between networks. [CNMC CUPS guide](https://www.cnmc.es/sites/default/files/editor_contenidos/Energia/Consumidores/3.1.%20El%20CUPS.pdf), [P.O. 10.8 §§4–5][source-1].

- **Two additional characters.** **SOURCED** for 20 or 22 characters across both sectors. The default permits two further ASCII letters or digits. The electricity procedure assigns a decimal digit and one of F, P, R, C, X, Y or Z for the boundary, metering or recording role. Both positions survive canonicalization. The cross-sector grammar can admit unsupported extension combinations. [CNMC Circular 1/2018, art. 2(j)](https://www.boe.es/eli/es/cir/2018/04/18/1/con), [P.O. 10.8 §4.2][source-1].

- **Electric control pair.** **SOURCED.** In the Electricity profile the sixteen digits are reduced modulo 529. The quotient and remainder on division of that residue by 23 separately index TRWAGMYFPDXBNJZSQVHLCKE starting at zero. The extension does not participate. The 2002 and 2009 procedures give the same arithmetic and worked dispatch-point examples. A different numeric body can produce identical controls. [2002 operating procedure §5](https://www.boe.es/buscar/doc.php?id=BOE-A-2002-24337), [2009 procedure §§4–5][source-1].

- **Gas controls.** **UNSOURCED** for a sector-wide rejecting arithmetic rule. Natural-gas RD 1434/2002 art. 43 requires the complete CUPS. The CNMC LIQUID gas specification uses it as a key. Neither publishes a control equation. The regulator's gas-guide illustration ends in CD where the same digits yield MW in P.O. 10.8. That illustration demonstrates formatting only. A municipal gas tender has a matching pair, consistent with continued use of that algorithm by some distributors. Neither observation determines an all-gas rule. Default detection claims format only. [RD 1434/2002](https://www.boe.es/buscar/act.php?id=BOE-A-2002-25421), [Andújar municipal gas tender, 2025–27](https://contrataciondelestado.es/FileSystem/servlet/GetDocumentByIdServlet?DocumentIdParam=KUZALplMF0V1BlTpycxvz1Nx7sVuYatS%2FABoQZGs4wPwexsrQyR50UWHG%2F7f0a67UHYS6fioZTBLYmMqKvhhQP86%2FDD%2F0OpVGFTUAvQ8HOpJOVDbGCDM%2BMigrvuVS7Rv&cifrado=QUC1GjXXSiLkydRHJBmbpw%3D%3D), [CNMC LIQUID §3.5](https://sede.cnmc.gob.es/sites/default/files/2026-02/INSTRUCCIONES%20LIQUID%20v5.pdf), [CNMC gas guide](https://www.cnmc.es/facil-para-ti/que-hace-la-cnmc-para-consumidores/consumidores-gas).

The independent controls use the BOE illustrations and synthetic residues, including changes to each control position. Public supply-point numbers can disclose information about premises. String conversion and JSON return canonical text. Select the masked format for display. The validation profiles establish no supply, address, customer, billing or distributor status. Authority originals stay outside the package.

The native Faker uses the unextended electricity form. The BOE operating procedure illustrates distributor 0987. Two independent six-position decimal draws fill the twelve point positions, preserving zeros, and the P.O. 10.8 pair completes the electricity-profile value. A local fixture gives no assurance that the point exists or is safe to use for operational billing. Gas controls and optional endpoint roles stay outside this domain. [2002 procedure §5, example 1](https://www.boe.es/buscar/doc.php?id=BOE-A-2002-24337), [2009 procedure §§4–5][source-1]

<a id="es-dni-nie-provenance"></a>

## DNI / NIE

`es.dni` · `Stdnum\ES\Dni`

**Encoded fields.** [Spain’s tax identification guide, §II](https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/spain-tin.pdf) distinguishes the two layouts. `niePrefix(): ?string` returns X, Y or Z on the NIE and `null` on the DNI. `registrationDigits(): string` preserves the seven NIE digits or eight DNI digits including leading zeros. `controlLetter(): string` reads the verified final letter. The numerical substitution used for NIE verification is not part of the registration digits. These fields do not establish nationality or residence.

**Deterministic generation.**

The formation sources were re-read for generation, independently of the existing
validator and its oracle fixtures:

- **SOURCED:** the [Ministerio del Interior's current NIF/NIE control-table page](https://www.interior.gob.es/opencms/es/servicios-al-ciudadano/tramites-y-gestiones/dni/calculo-del-digito-de-control-del-nif-nie/)
  expressly names the foreigner identifier: “Los NIE de extranjeros residentes en
  España tienen una letra (X, Y, Z), 7 números y dígito de control.” It publishes
  division by 23, the complete remainder-to-letter table, and the X/Y/Z to 0/1/2
  substitution. The resulting table is `TRWAGMYFPDXBNJZSQVHLCKE`. Its current legal
  reference is Real Decreto 255/2025, article 12.
- **SOURCED:** [AEAT's *Personas físicas*, under DNI](https://sede.agenciatributaria.gob.es/Sede/ayuda/manuales-videos-folletos/manuales-practicos/guia-practica-cumplimentacion-modelo-censal-036/anexos/anexo-01-solicitud-nif-documentacion-aportar/informacion-sobre-numero-identificacion-fiscal/composicion-nif/personas-fisicas.html)
  identifies “DNI (Documento Nacional de Identidad)” and explicitly includes
  “ocho dígitos (teniendo en cuenta que los primeros pueden ser ceros)”. It gives
  nine characters including the final uppercase control letter and distinguishes
  K/L/M tax-administration forms from DNI/NIE.

`fake(?int $seed = null, ?DateTimeImmutable $now = null, ?string $niePrefix = null): static`
defaults unambiguously to DNI. It draws an integer from 0 through 99,999,999,
pads it to eight digits and appends the sourced letter. An exact `X`, `Y` or `Z`
requests that NIE series: draw 0 through 9,999,999, pad to seven digits, prepend
the requested letter and compute control over the substituted eight-digit body.
All 23 controls are possible in each branch. No arbitrary ban on an all-zero
numeric body is introduced. This describes a structural domain, not allocation.

The selector follows `seed` and `now` to preserve their ordinary positional use.
It is the only extra option; an unsupported prefix, including a lowercase value,
raises `InvalidArgumentException` before seeding. There are no contradictory
type/prefix options. Both generation branches have bounded direct construction;
neither retries. `now` is accepted and ignored: no issuance-date rule or current
series can be inferred from it.

**Historical representation:** [Orden INT/2058/2008, article único and transitional
clause](https://www.boe.es/buscar/doc.php?id=BOE-A-2008-12050), effective 2008-07-16,
changes the old annex's X plus eight numeric digits to the explicit nine-character
NIE composition. It names “Números de Identidad de Extranjeros asignados con
anterioridad” and preserves previously assigned numbers indefinitely. Generation
covers the current canonical nine-character form only. The existing parser's
length guard also excludes the old raw ten-character representation; this pass
does not change that acceptance policy or infer a new historical algorithm.
The order does not establish that a particular ten-character spelling was
assigned, nor a general conversion from it to the current form: this remains a
historical representation/source gap, not a demonstrated new false negative.
Unpadded DNI spellings remain the separately recorded limitation.

**Reservation and reality limits:** the Interior and AEAT formation pages and
the 2008 order establish no reserved test-number domain. Searches of Interior's
DNI material and AEAT's NIF test material did not establish such a catalogue.
AEAT's [ECOT web-service specification, version 1.4, p.4](https://www3.agenciatributaria.gob.es/static_files/common/internet/dep/aduanas/es/aeat/dit/adu/adws/certificados/Especificaciones_WS_ObligacionesTributarias_ECOT_V1.4.pdf)
does document all-letter service-specific fictitious NIF markers, but they are
neither structurally valid DNI/NIE values nor a reserved series for this Faker.
Generated values can coincide with issued personal identifiers. No allocation,
non-allocation, identity, or reservation is asserted. There is no public personal
existence oracle; that missing reality check remains an open risk. No rejecting
validator rule is added by generation.

Synthetic tests independently evaluate decimal remainders and the authority
table, cover all 23 letters and zero/full-width boundaries, and sweep 2,000 seeds
separately for DNI and each of NIE X/Y/Z. National and EU NIF-based VAT parser
round trips prove parser conformance only, not VAT registration.

### Validation rules

- Whitespace and hyphens are stripped and the value upper-cased. **No separate grade**.
- Non-empty and only [0-9A-Z] after normalisation, else InvalidFormat (character class is checked before length). **Sourced**.
- Exactly 9 characters, else InvalidLength. **Sourced**.
- The seven middle characters (positions 2-8) must be digits, else InvalidFormat. **Sourced**.
- Leading character: a digit selects the DNI (body = the 8 leading digits); X/Y/Z selects the NIE (X/Y/Z mapped to 0/1/2, body = that digit + the 7 middle digits). **Sourced**.
- Any other leading letter - the K/L/M special NIFs, a CIF organisation letter, or a letter used by no NIF form - is InvalidFormat. **Library policy**.
- Check letter = TRWAGMYFPDXBNJZSQVHLCKE[body mod 23]; a mismatch with the 9th character is InvalidChecksum. **Sourced**.

**Rule sources**

- Ministerio del Interior / Dirección General de la Policía (DNI/NIE format) — Ministerio del Interior / Dirección General de la Policía.
- Ministerio del Interior / AEAT published control-letter table — Ministerio del Interior / AEAT. «**Check letter (SOURCED).** `TABLE[body mod 23]` with `TABLE = "TRWAGMYFPDXBNJZSQVHLCKE"`, where the body is the 8 DNI digits, or the `X/Y/Z→0/1/2` substitution plus the 7 NIE digits.»

### Issuance and scope

**Identifier `ES.NIF.NATURAL` — número de identificación fiscal de las personas físicas.**

- **Issuing authority:** Ministerio del Interior — Dirección General de la Policía (DNI, NIE); Agencia Estatal de Administración Tributaria (K / L / M forms)
- **English name:** tax identification number of natural persons (DNI / NIE / K / L / M)
- **Structure as published:** 9 characters: 8 digits + control letter (DNI); X/Y/Z + 7 digits + control letter (NIE); K/L/M + 7 characters + control letter

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`ES-RD1065`). «Artículo 19. El número de identificación fiscal de las personas físicas de nacionalidad española. 1. Para las personas físicas de nacionalidad española, …».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`ES-RD1065`). «Artículo 18. … 1. Las personas físicas y jurídicas … tendrán un número de identificación fiscal para sus relaciones de naturaleza o con trascendencia tributaria.».
- **Vat** — ambiguous, not declared (`ES-RD1065`). «A efectos del Impuesto sobre el Valor Añadido, para las personas o entidades que realicen operaciones intracomunitarias …, el número de identificación será el definido de acuerdo con lo establecido en este reglamento, …».
- **Company** — distinct identifier, not declared (`ES-RD1065`).
- **Social security** — distinct identifier, outside the registry vocabulary (`ES-TGSS`).

### Sources

- [Real Decreto 1065/2007 (Reglamento General de las actuaciones y los procedimientos de gestión e inspección tributaria), arts. 18-25 — BOE-A-2007-15984][source-2]. Agencia Estatal Boletín Oficial del Estado (consolidated text). Current, accessed 2026-07-23. `ES-RD1065`. «Artículo 18. Obligación de disponer de un número de identificación fiscal … 1. Las personas físicas y jurídicas, así como los obligados tributarios a que se refiere el artículo 35.4 de la Ley 58/2003 … tendrán un número de identificación fiscal para …»

- [Spain - Information on Tax Identification Numbers][source-3]. OECD (jurisdiction-supplied). Current, accessed 2026-07-23. `ES-OECD`. «Natural persons of Spanish nationality: Generally, the TIN is the number on your National Identity Card, issued by the Ministry of Internal Affairs (General Directorate of Police).»

- [TIN Country Sheet: Spain (ES), version 07/09/2015 — file TIN_-_country_sheet_ES_en.pdf in TIN_by_country_en.zip](https://taxation-customs.ec.europa.eu/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en?filename=TIN_by_country_en_0.zip). European Commission, TIN on EUROPA (jurisdiction-supplied). Current, accessed 2026-07-23. `ES-EUTIN`. «* DNI = Documento Nacional de Identidad (National Identity Card) ** NIE = Número de Identificación de Extranjero (Foreigners' Identification Number)»

- [Solicitar el Número de la Seguridad Social][source-4]. Tesorería General de la Seguridad Social (Import@ss). Current, accessed 2026-07-23. `ES-TGSS`. «El Número de la Seguridad Social (NUSS) es el número con el que la Seguridad Social te identifica. También se conoce como Número de Afiliación (NAF).»

**Open questions**

- ES DNI: numbers written without leading zeros are rejected (known limitation)

<a id="es-nif-provenance"></a>

## Spanish VAT (NIF)

`es.vat` · `Stdnum\ES\Vat`

9-character DNI/NIE/specialKLM/CIF branches with their current branch-specific controls and unsourced limits.

**Generation.** Exactly one DNI/NIE Faker call; national personal NIF digits/letter only.

### Validation rules

- Separators are removed and the value upper-cased: whitespace, hyphen, dot, slash, comma, colon (shared Support\VatSeparators::strip). **Library policy**.
- An optional leading 'ES' country prefix is stripped once. **No separate grade**.
- Non-empty and only [0-9A-Z] after normalisation, else InvalidFormat (character class is checked before length). **Sourced**.
- Exactly 9 characters, else InvalidLength. **Sourced**.
- The seven middle characters (positions 2-8) must be digits for every scheme, else InvalidFormat unless the value is a declared K/L/M NIF with a letter-bearing middle (next row). **Sourced**.
- A K/L/M NIF with a letter-bearing middle (RD 1065/2007: 'siete caracteres alfanuméricos') — K, L or M, seven characters from 0-9 and A-Z that are not all digits, and a letter — is rejected UnsupportedIdentifierClass instead of InvalidFormat (declared class es-klm-nif); it is not validated. **Library policy**.
- The leading character selects the control scheme: a digit = DNI, X/Y/Z = NIE, K/L/M = special personal NIF, one of A-H, J, N, P-S, U, V, W = CIF; any other leading letter (I, O, T) is InvalidFormat. **Sourced**.
- K/L/M special personal NIF: check letter = TRWAGMYFPDXBNJZSQVHLCKE[middle 7 digits mod 23], else InvalidChecksum (`es-vat-klm-control`). **Corroborated**.
- DNI (digit-led): check letter = TRWAGMYFPDXBNJZSQVHLCKE[leading 8 digits mod 23], else InvalidChecksum. **Sourced**.
- NIE (X/Y/Z-led): X/Y/Z -> 0/1/2, then check letter = TRWAGMYFPDXBNJZSQVHLCKE[resulting 8 digits mod 23], else InvalidChecksum. **Sourced**.
- CIF organisation letters: A, B, C, D, E, F, G, H, J, P, Q, R, S, U, V (Spanish entities), N (foreign entity), W (permanent establishment of a non-resident). **Sourced**.
- CIF control: the Luhn check digit computed over the middle 7 digits (`es-vat-cif-control`). **Unsourced**. 3 (repealed since 01/01/2008 by RD 1065/2007, disposición derogatoria única, apartado 1.a), RD 1065/2007 art.
- CIF control presentation: EITHER the digit or its letter in JABCDEFGHI is accepted for every organisation letter; the per-org-type digit-vs-letter rule is not enforced (`es-vat-cif-control`). **Unsourced**.
- Per-value facets (BranchFaceted::kinds()): [Vat, Tax, Person] when the accepting branch is a DNI, NIE or K/L/M (natural person); [Vat, Tax, Company] for a CIF. **Sourced**.
- Dispatcher entry fromNationalNumber(): after separator stripping, a value still leading with 'ES' is a doubled prefix -> InvalidFormat (no prefix strip on this path). **Library policy**.

**Rule sources**

- [Real Decreto 1065/2007, art. 25.1 (BOE-A-2007-15984)][source-2] — Agencia Estatal Boletín Oficial del Estado (consolidated text), consolidated text, retrieved 2026-07-23. «…para las personas o entidades que realicen operaciones intracomunitarias a las que se refiere el apartado 2, el número de identificación será el definido de acuerdo con lo establecido en este reglamento, al que se antepondrá el prefijo ES…»
- [Ministerio del Interior (DNI/NIE structure); Orden EHA/451/2008, art. 2 (CIF composition)](https://www.boe.es/diario_boe/txt.php?id=BOE-A-2008-3580). «El número de identificación fiscal de las personas jurídicas y entidades sin personalidad jurídica estará compuesto por nueve caracteres... a) Una letra... b) Un número aleatorio de siete dígitos. c) Un carácter de control."*»
- [Ministerio del Interior (DNI/NIE structure); Orden EHA/451/2008, art. 2 (BOE-A-2008-3580)][source-5] — Agencia Estatal Boletín Oficial del Estado (consolidated text), art. 3 as amended by Orden HAP/5/2016; retrieved 2026-07-23. «El número de identificación fiscal de las personas jurídicas y entidades sin personalidad jurídica estará compuesto por nueve caracteres»
- [Ministerio del Interior (DNI/NIE structure); Orden EHA/451/2008, art. 2 (a 7-digit random number, CIF)](https://www.boe.es/diario_boe/txt.php?id=BOE-A-2008-3580).
- [Real Decreto 1065/2007 (RGAT art. 19.2 for K and L, art. 20.2 for M)][source-2]. «Dicho número estará integrado por nueve caracteres con la siguiente composición: una letra inicial, que será la M, destinada a indicar la naturaleza de este número, siete caracteres alfanuméricos y un carácter de verificación alfabético.»
- Ministerio del Interior (DNI/NIE); RD 1065/2007 arts. 19.2 and 20.2 (K/L/M structure); Orden EHA/451/2008 arts. 3-5 (CIF letters). «the Spanish **NIF** (Número de Identificación Fiscal): a single 9-character number whose **leading character selects one of four control schemes**»
- [python-stdnum lineage (the DNI mod-23 reused); RD 1065/2007 art. 19.2 fixes the K/L/M structure only](https://www.boe.es/buscar/pdf/2007/BOE-A-2007-15984-consolidado.pdf).
- Ministerio del Interior, "Cálculo del dígito de control del NIF/NIE" — Ministerio del Interior, verified 2026-07-13.
- [Orden EHA/451/2008, arts. 3-5 (BOE-A-2008-3580)][source-5] — Agencia Estatal Boletín Oficial del Estado (consolidated text), art. 3 as amended by Orden HAP/5/2016, in force 16/01/2016; retrieved 2026-07-23. «Para las entidades españolas, el número de identificación fiscal comenzará con una letra, que incluirá información sobre su forma jurídica de acuerdo con las siguientes claves: A. Sociedades anónimas. B. Sociedades de responsabilidad limitada.…»
- [Real Decreto 1065/2007, arts. 19-22][source-2]; [Orden EHA/451/2008, art. 2][source-5].

### Limits of the evidence

- **UNSOURCED.** CIF control arithmetic (the Luhn-variant over the middle 7 digits, accepted as either a digit or its letter form) and the letter-vs-digit-by-org-type rule (`es-vat-cif-control`). Decreto 2423/1975 (Art. 3; repealed since 01/01/2008 by RD 1065/2007, disposición derogatoria única, apartado 1.a), RD 1065/2007 (Art. 22) and Orden EHA/451/2008 (Arts. 2–5) each state only that "un carácter de control" exists — and source the org-type *letter set* — but none publishes the control computation, nor which org-types take a letter vs a digit control. That rule circulates only in community tools with no located authority citation. **Open question.** An AEAT publication of the CIF control-character algorithm and the org-type letter-vs-digit rule.

- **CORROBORATED.** A K, L or M special NIF with seven middle digits uses the mod-23 letter table `TRWAGMYFPDXBNJZSQVHLCKE`. RD 1065/2007 permits seven alphanumeric characters under art. 19.2 for K and L and art. 20.2 for M. The Interior Ministry’s DNI/NIE arithmetic alone cannot establish the control rule for these prefixes. Letter-bearing middle fields remain unsupported. [Evidence and open question](../../PROVENANCE.md#es-vat-klm-control)

### Issuance and scope

**Identifier `ES.NIF.NATURAL` — número de identificación fiscal de las personas físicas.**

- **Issuing authority:** Ministerio del Interior — Dirección General de la Policía (DNI, NIE); Agencia Estatal de Administración Tributaria (K / L / M forms)
- **English name:** tax identification number of natural persons (DNI / NIE / K / L / M)
- **Structure as published:** 9 characters: 8 digits + control letter (DNI); X/Y/Z + 7 digits + control letter (NIE); K/L/M + 7 characters + control letter

**Uses in the registry**

- **Person** — issued for this purpose, `Kind::Person` declared (`ES-RD1065`). «Artículo 19. El número de identificación fiscal de las personas físicas de nacionalidad española. 1. Para las personas físicas de nacionalidad española, …».
- **Tax** — issued for this purpose, `Kind::Tax` declared (`ES-RD1065`). «Artículo 18. … 1. Las personas físicas y jurídicas … tendrán un número de identificación fiscal para sus relaciones de naturaleza o con trascendencia tributaria.».
- **Vat** — ambiguous, `Kind::Vat` declared (`ES-RD1065`). «A efectos del Impuesto sobre el Valor Añadido, para las personas o entidades que realicen operaciones intracomunitarias …, el número de identificación será el definido de acuerdo con lo establecido en este reglamento, …».
- **Company** — distinct identifier, `Kind::Company` declared (`ES-RD1065`).
- **Social security** — distinct identifier, outside the registry vocabulary (`ES-TGSS`).

### Sources

- [Real Decreto 1065/2007 (Reglamento General de las actuaciones y los procedimientos de gestión e inspección tributaria), arts. 18-25 — BOE-A-2007-15984][source-2]. Agencia Estatal Boletín Oficial del Estado (consolidated text). Current, accessed 2026-07-23. `ES-RD1065`. «Artículo 18. Obligación de disponer de un número de identificación fiscal … 1. Las personas físicas y jurídicas, así como los obligados tributarios a que se refiere el artículo 35.4 de la Ley 58/2003 … tendrán un número de identificación fiscal para …»

- [Spain - Information on Tax Identification Numbers][source-3]. OECD (jurisdiction-supplied). Current, accessed 2026-07-23. `ES-OECD`. «Natural persons of Spanish nationality: Generally, the TIN is the number on your National Identity Card, issued by the Ministry of Internal Affairs (General Directorate of Police).»

- [TIN Country Sheet: Spain (ES), version 07/09/2015 — file TIN_-_country_sheet_ES_en.pdf in TIN_by_country_en.zip](https://taxation-customs.ec.europa.eu/document/download/72b3eef6-59a9-4755-b1d5-b86a7252655d_en?filename=TIN_by_country_en_0.zip). European Commission, TIN on EUROPA (jurisdiction-supplied). Current, accessed 2026-07-23. `ES-EUTIN`. «* DNI = Documento Nacional de Identidad (National Identity Card) ** NIE = Número de Identificación de Extranjero (Foreigners' Identification Number)»

- [Solicitar el Número de la Seguridad Social][source-4]. Tesorería General de la Seguridad Social (Import@ss). Current, accessed 2026-07-23. `ES-TGSS`. «El Número de la Seguridad Social (NUSS) es el número con el que la Seguridad Social te identifica. También se conoce como Número de Afiliación (NAF).»

**Identifier `ES.NIF.ENTITY` — número de identificación fiscal de las personas jurídicas y entidades sin personalidad jurídica.**

- **Issuing authority:** Agencia Estatal de Administración Tributaria (AEAT)
- **English name:** tax identification number of legal persons and entities without legal personality (CIF-form NIF)
- **Structure as published:** 9 characters: 1 letter (legal form / foreign entity / permanent establishment) + a 7-digit random number + 1 control character

- **Person** — a distinct identifier, `Kind::Person` declared (`ES-RD1065`).

- **Tax** — issued for this purpose, `Kind::Tax` declared (`ES-RD1065`). «Artículo 18. … 1. Las personas físicas y jurídicas … tendrán un número de identificación fiscal para sus relaciones de naturaleza o con trascendencia tributaria.».

- **Vat** — ambiguous, `Kind::Vat` declared (`ES-RD1065`).

- **Company** — issued for this purpose, `Kind::Company` declared (`ES-EHA451`). «Artículo 3. Claves sobre la forma jurídica de entidades españolas. Para las entidades españolas, el número de identificación fiscal comenzará con una letra, que incluirá información sobre su forma jurídica de acuerdo con las siguientes claves: A. …».

- **Social Security** — a distinct identifier, outside the registry vocabulary (`ES-TGSS`).

- [Orden EHA/451/2008, por la que se regula la composición del número de identificación fiscal de las personas jurídicas y entidades sin personalidad jurídica — BOE-A-2008-3580 (art. 3 as amended by Orden HAP/5/2016, in force 16/01/2016)][source-5]. Agencia Estatal Boletín Oficial del Estado (consolidated text), current, accessed 2026-07-23. `ES-EHA451`. «Artículo 2. Composición del número de identificación fiscal de las personas jurídicas y entidades sin personalidad jurídica. El número de identificación fiscal de las personas jurídicas y entidades sin personalidad jurídica estará compuesto por nueve …»

- [Real Decreto 1065/2007 (Reglamento General de las actuaciones y los procedimientos de gestión e inspección tributaria), arts. 18-25 — BOE-A-2007-15984][source-2]. Agencia Estatal Boletín Oficial del Estado (consolidated text), current, accessed 2026-07-23. `ES-RD1065`. «Artículo 18. Obligación de disponer de un número de identificación fiscal … 1. Las personas físicas y jurídicas, así como los obligados tributarios a que se refiere el artículo 35.4 de la Ley 58/2003 … tendrán un número de identificación fiscal para …»

- [Spain - Information on Tax Identification Numbers][source-3]. OECD (jurisdiction-supplied), current, accessed 2026-07-23. `ES-OECD`. «Natural persons of Spanish nationality: Generally, the TIN is the number on your National Identity Card, issued by the Ministry of Internal Affairs (General Directorate of Police).»

- [Solicitar el Número de la Seguridad Social][source-4]. Tesorería General de la Seguridad Social (Import@ss), current, accessed 2026-07-23. `ES-TGSS`. «El Número de la Seguridad Social (NUSS) es el número con el que la Seguridad Social te identifica. También se conoce como Número de Afiliación (NAF).»

**Identifier `ES.NIF-IVA` — número de identificación fiscal a efectos del Impuesto sobre el Valor Añadido.**

- **Issuing authority:** Agencia Estatal de Administración Tributaria (AEAT), on inclusion in the Registro de operadores intracomunitarios (ROI)
- **English name:** VAT identification number
- **Structure as published:** ES + the 9-character NIF

- **Person** — issued for this purpose, `Kind::Person` declared (`ES-RD1065`). «Artículo 25. Especialidades del número de identificación fiscal de los empresarios o profesionales a efectos del Impuesto sobre el Valor Añadido. …».

- **Tax** — issued for this purpose, `Kind::Tax` declared (`ES-RD1065`). «Artículo 25. Especialidades del número de identificación fiscal de los empresarios o profesionales a efectos del Impuesto sobre el Valor Añadido. … A efectos del Impuesto sobre el Valor Añadido, …».

- **Vat** — issued for this purpose, `Kind::Vat` declared (`ES-RD1065`). «Artículo 25. Especialidades del número de identificación fiscal de los empresarios o profesionales a efectos del Impuesto sobre el Valor Añadido. 1. A efectos del Impuesto sobre el Valor Añadido, …».

- **Company** — issued for this purpose, `Kind::Company` declared (`ES-RD1065`). «Artículo 25. Especialidades del número de identificación fiscal de los empresarios o profesionales a efectos del Impuesto sobre el Valor Añadido. … d) Las personas jurídicas que no actúen como empresarios o profesionales, …».

- **Social Security** — a distinct identifier, outside the registry vocabulary (`ES-TGSS`).

- [Real Decreto 1065/2007 (Reglamento General de las actuaciones y los procedimientos de gestión e inspección tributaria), arts. 18-25 — BOE-A-2007-15984][source-2]. Agencia Estatal Boletín Oficial del Estado (consolidated text), current, accessed 2026-07-23. `ES-RD1065`. «Artículo 18. Obligación de disponer de un número de identificación fiscal … 1. Las personas físicas y jurídicas, así como los obligados tributarios a que se refiere el artículo 35.4 de la Ley 58/2003 … tendrán un número de identificación fiscal para …»

- [Solicitar el Número de la Seguridad Social][source-4]. Tesorería General de la Seguridad Social (Import@ss), current, accessed 2026-07-23. `ES-TGSS`. «El Número de la Seguridad Social (NUSS) es el número con el que la Seguridad Social te identifica. También se conoce como Número de Afiliación (NAF).»

- **K/L/M NIF with an alphanumeric middle** (`es-klm-nif`, es.vat): recognised offline and reported as `unsupported_identifier_class`. K, L or M, seven characters from 0–9 and A–Z that are not all digits, and a letter (RD 1065/2007 art. 19.2 for K and L, art. 20.2 for M). No check exists for a letter-bearing middle, so the shape alone decides.

Further source material: [Interior control publication](https://www.interior.gob.es/opencms/es/servicios-al-ciudadano/tramites-y-gestiones/dni/calculo-del-digito-de-control-del-nif-nie/)

<a id="es-referencia-catastral-provenance"></a>

## Spanish cadastral property reference

`es.referencia_catastral` · `Stdnum\ES\ReferenciaCatastral`

**Encoded fields.** For the DGC exchange type `rc`, `parcelReference(): string` returns the complete fourteen-character parcel reference, `propertyCode(): string` the four digits identifying the property within it (`car`) and `controlCharacters(): string` the last two characters as supplied in canonical case. Positional hyphens and Ñ survive. This split does not establish urban or rural class, reconstruct a location or verify the controls.

Twenty-character DGC property reference with the four-digit cargo and both control positions.

**Generation.** Rural LDC exchange field, 13077A018, parcel 00001–99999, property 0000, then two literal dashes.

**PARTIAL.** The Dirección General del Catastro identifies the field as “el identificador oficial y obligatorio de los bienes inmuebles” and specifies “Está compuesta de veinte caracteres.” This contract covers the complete DGC property reference in common territory. The separate foral registers and the Registro de la Propiedad have their own identifiers. [DGC definition and urban/rural illustrations](https://www.catastro.hacienda.gob.es/es-ES/referencia_catastral.html)

- **Complete identity.** **SOURCED.** Fourteen parcel characters precede four property digits and two control characters. The search interface also accepts fourteen parcel characters or eighteen property characters without controls. Neither input supplies the complete field. All four cargo digits, including 0000, are significant. [DGC search help](https://www.catastro.hacienda.gob.es/ayuda/ayuda_consulta_localizacion.htm).

- **Representation.** **SOURCED** for the complete exchange type `rc`. Both seven-character parcel fields admit A–Z, 0–9 and hyphen. The four-position `car` field is decimal. Each `cc` admits A–Z, Ñ or hyphen. A positional hyphen is preserved. The two documented space groupings are 7/7/4/2 and rural 2/3/1/3/5/4/2. Editorial case folding accepts lowercase spellings. The exchange alphabet admits placeholders and implausible field combinations. [DGC LDC schema, rc, pcatastral1, pcatastral2, car, cc](https://www.catastro.hacienda.gob.es/ws/esquemas/ldc.xsd).

- **Class, history and controls.** **SOURCED** for two controls and separate class-dependent field meanings. Circular 07.04/06 instructs retention even of existing references that depart from the norm. Its 2008 amendment gives special properties a distinct layout. Rejecting every parcel outside a single urban or rural template would exclude these records. **UNSOURCED** for an all-period rejection equation. The circular mentions the control algorithm, gives illustrations with placeholder letters, and supplies no weights or conversion table. Search help and the exchange schema do not supply them either. A changed control can pass. Older records outside the exchange grammar can fail. [DGC Circular 07.04/06, instructions 1–3](https://www.catastro.hacienda.gob.es/documentos/07042006.pdf) [Amendment 07.04/08P](https://www.catastro.hacienda.gob.es/documentos/07042008_P.pdf).

The published urban and rural illustrations and constructed boundary cases exercise both presentations offline. The DGC materials establish no reserved property-reference generation series. Allocation, location, ownership and registration remain unknown. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.**

The DGC describes the reference as “el identificador oficial y obligatorio de los bienes inmuebles”. Its rural example groups the province, municipality, sector and polygon as 13 / 077 / A / 018, followed by a five-digit parcel and four-digit property field. This exchange-only profile fixes those first four fields together, varies the parcel from 00001 through 99999 and fixes the property field at the illustrated 0000. The LDC schema names the complete type “Referencia catastral” and permits a literal hyphen in each `cc` position. Generation uses the two literal hyphens allowed by the exchange schema. Parcel assignment and issuer control letters remain outside this profile. A source-qualified issuer calculation would be required for a control-constrained profile. [DGC rural field and example](https://www.catastro.hacienda.gob.es/es-ES/referencia_catastral.html) · [DGC LDC schema, rc and cc](https://www.catastro.hacienda.gob.es/ws/esquemas/ldc.xsd)

<a id="es-ccc-provenance"></a>

## Spanish Código Cuenta Cliente

`es.ccc` · `Stdnum\ES\Ccc`

**Domestic fields.** `institutionCode(): string`, `officeCode(): string`,
`checkDigits(): string` and `accountNumber(): string` preserve the 4/4/2/10
digits in the order of Cuaderno 34-11, Annex 1 §1.1 below. The final field
is the bank's “Número de Cuenta: (10 dígitos)”. In the worked example on
p. 8, `Ccc::parse('0012 0345 03 0000067890')->checkDigits()` returns
`'03'`. These national controls are distinct from the international IBAN pair.

**PASS** for the standard twenty-digit CCC. Banks assign their own customer and office numbers. Banco de España assigns the credit institution code. The banking associations' Cuaderno 34-11 identifies the complete field as “El Código Cuenta Cliente (CCC) está formado por un conjunto de 20 dígitos numéricos”. Annex 1.2 specifies its two local controls. [Cuaderno 34-11, February 2008, Annex 1, pp. 7–8](https://www.caixabank.es/deployedfiles/empresas/Estaticos/pdf/Transferenciasyficheros/Reg34-11Febrero2008.pdf)

- **Representation.** **SOURCED.** Four institution digits, four office digits, two control digits and ten account digits. ECBS illustrates 20 contiguous electronic digits and written groups of 4/4/2/10 with spaces. Its summary table also prints those groups with full stops. Each field retains all leading zeros. Mixed separators and other layouts fall outside these supported presentations. [ECBS TR201 v3.23, summary table and Spain pp. 137–138](https://www.cnb.cz/export/sites/cnb/cs/platebni-styk/.galleries/iban/download/TR201.pdf).

- **Both controls.** **SOURCED.** The first digit checks the eight institution and office digits together. The second checks the ten account digits. Starting at the units position, the weights are 6, 3, 7, 9, 10, 5, 8, 4, 2 and 1. The eight-position field uses the first eight weights. Subtract each weighted sum's residue modulo eleven from eleven, mapping 11 to 0 and 10 to 1. Cuaderno 34-11's worked example gives sums of 88 for the institution and office and 206 for the account, yielding controls 0 and 3. [Cuaderno 34-11 §§1.1–1.2](https://www.caixabank.es/deployedfiles/empresas/Estaticos/pdf/Transferenciasyficheros/Reg34-11Febrero2008.pdf).

- **Historical and current use.** **SOURCED.** Banco de España Circular 11/1990 names the CCC and describes distinct institution/office and account controls on paper instruments. ECBS records communication of the standard structure to customers in 1993. Banco de España describes Spanish IBAN use from February 2014 and the continuing domestic fields within it. The international control pair, BIC and short account field have independent meanings. Historical print layouts may require transcription into the supported full CCC. [BOE, Circular 11/1990](https://www.boe.es/eli/es/cir/1990/11/06/11/dof/spa/pdf), [Banco de España, account-number guide](https://clientebancario.bde.es/pcb/es/blog/que-se-esconde-tras-los-numeros-de-tu-cuenta-corriente-.html).

- **Allocation and existence.** **UNSOURCED** for a fixed historical list of valid institution or branch allocations and for a reserved unassigned test domain. The equations can accept inactive, unknown and unissued combinations. A current directory would incorrectly exclude historical allocations.

`value()`, `compact()` and explicit Raw give all twenty digits. String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence. Offline checks provide no evidence of ownership, issuance or operating status. The banking circular and technical originals remain private.

The native Faker draws four institution digits, four office digits and ten account digits in order. It inserts the two controls from Annex 1.2, preserving leading zeros in every component. Both complements 10 and 11 have their special mappings. This structural CCC can match an issued account. The method makes no payment-routing or account-allocation claim.

<a id="es-postal-code-provenance"></a>

## Spanish código postal

`es.postal_code` · `Stdnum\ES\PostalCode`

**SOURCED structural validator and component-qualified Faker.** The January 1984 implementing order, arts. 1–2, names the “cinco dígitos del Código Postal” and requires them “sin omitir ninguno de ellos”. UPU prints 09692, 29400 and 45012 as Spanish postcodes and describes five digits before the locality. Preserve every digit as text, including leading zero. Accept five contiguous ASCII digits with no country prefix or separator. [Implementing order](https://www.boe.es/diario_boe/txt.php?id=BOE-A-1984-3487) · [UPU, Spain](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/espEn.pdf)

**Province prefix.** The order assigns the first two digits to the province of the national geographic code. INE's official province table gives 01–50, 51 Ceuta and 52 Melilla. The September 1995 amending order names Ceuta and Melilla and adopts the last two prefixes expressly, mandatory from 1 February 1996. Formerly they used those of Cádiz and Málaga. Both historical prefixes remain possible within the lexical domain. This also includes the island provinces. No other prefix represents a province or these autonomous cities in this field. The three trailing digits represent delivery routes or areas. No assignment table is applied to them. [INE, provincial codes](https://www.ine.es/daco/daco42/codmun/cod_provincia.htm) · [1995 amendment](https://www.boe.es/diario_boe/txt.php?id=BOE-A-1995-21835)

**Scope.** The older district number used during transition is outside this five-digit contract. Neither locality matching nor a particular allocation period is inferred. A synthetic result draws uniformly over 01000–52999, restoring zero padding to width five. Province membership is the sole additional corroboration for detection. The full code can be unassigned or belong to a different address. [1984 transition and delivery fields](https://www.boe.es/diario_boe/txt.php?id=BOE-A-1984-3487)

Python 2.2 also accepts inputs with embedded or surrounding whitespace and full-width digits. These differences concern input spelling. [Source-adjudicated oracle observations](../../tests/Oracle/fixtures/es-postalcode.json)

<a id="es-cae-provenance"></a>

## Spanish excise activity and establishment code

`es.cae` · `Stdnum\ES\Cae`

**Registration fields.** `usesModernLayout(): bool` identifies the 13-character
spelling with `ES000`. Under [Royal Decree 87/2005, transitional provision 3](https://www.boe.es/buscar/doc.php?id=BOE-A-2005-1572)
existing registrations also took this prefix from 1 April 2005.
It does not date the original registration.

The [original regulation](https://www.boe.es/buscar/doc.php?id=BOE-A-1995-18266)
and [consolidated art. 41(2)](https://www.boe.es/buscar/act.php?id=BOE-A-1995-18266#a41)
give the same fields in the final eight positions. `officeCode(): string`
reads two digits for the registering office. `activityCode(): string` reads
the next two characters. `registrationSequence(): string` returns the three
positions for the “número secuencial de inscripción” within that office and activity.
These can include letters in the modern profile. For example,
`Cae::parse('ES00090BC0Z2A')->registrationSequence()` returns `'0Z2'`.
`controlLetter(): string` reads the supplied final letter without checking
its arithmetic. No activity lookup is performed.

A historical eight-character activity and establishment field, or the modern ES000 prefix and eight characters. Two office digits, two activity characters, three serial places and a final uppercase letter. Historical serials are decimal. The modern serial uses a bounded alphanumeric envelope.

**PARTIAL.** The Spanish tax administration registers each excise activity and, where applicable, its establishment in the territorial register. Article 41 names the *código de actividad y del establecimiento* and says it “identifica una determinada actividad y el establecimiento donde, en su caso, se ejerce”. A holder can have several registrations. The Tax facet describes this excise purpose. SILICIE reports the holder's NIF and the establishment's CAE in separate fields. The EU-wide excise operator contract in eu.excise targets the SEED operator registration. Its broad exchange envelope can also contain Spanish establishment numbers. [Excise Regulations, art. 41](https://www.boe.es/buscar/act.php?id=BOE-A-1995-18266#a41), [AEAT registration](https://sede.agenciatributaria.gob.es/Sede/impuestos-especiales-medioambientales/censo-impuestos-especiales-medioambientales/registro-impuestos-especiales-fabricacion.html?faqId=3cc75c714b11c710VgnVCM100000dc381e0aRCRD), [AEAT SILICIE v2, §5](https://www3.agenciatributaria.gob.es/static_files/common/internet/dep/aduanas/es/aeat/adsi/lico/documentacion/ws/v2/IESM5V2.pdf).

- **Historical field.** **SOURCED.** The 1991 Customs Circular and original 1995 art. 41 specify eight positions. Two office digits precede two activity characters, three decimal serial digits and a control letter. The qualified compact spelling uses uppercase ASCII letters and keeps all digits. Preserving eight-place input accommodates historical documents. A modern entry with its entire prefix removed can therefore pass as a historical field. [Circular 1028/1991, first instruction](https://www.boe.es/boe/dias/1991/12/25/pdfs/A41503-41510.pdf), [Royal Decree 1165/1995, original art. 41](https://www.boe.es/buscar/doc.php?id=BOE-A-1995-18266).

- **Modern field.** **SOURCED.** Royal Decree 87/2005 makes its new spelling applicable from **1 April 2005**. Holders of the specified pre-existing cards were directed to prepend ES000. Modern art. 41 retains the office, activity, serial and letter. AEAT’s CaeTipo schema documents the national spelling inside its comment on the original national-only pattern. It admits two decimal office digits followed by five uppercase alphanumeric positions and one uppercase letter after ES000. Combined with art. 41 these five positions are two for the activity and three for the sequence. Keep the supplied edition and significant zeros. The current shared XML type has a broader envelope for foreign SEED values. Using it without the Spanish rule would accept foreign registrations. [Royal Decree 87/2005, art. 3 and transitional provision 3](https://www.boe.es/buscar/doc.php?id=BOE-A-2005-1572), [AEAT CaeTipo and national selector](https://www3.agenciatributaria.gob.es/static_files/common/internet/dep/aduanas/es/aeat/adsi/lico/ws/v2/comun/Tipos.xsd), [current art. 41](https://www.boe.es/buscar/act.php?id=BOE-A-1995-18266#a41).

- **Activities and offices.** **SOURCED** for their positions and purpose. The 2006 inventory includes letter/digit and two-letter activities. Orders subsequently changed the lists, including EH and DH. Some old electricity CAEs became CIEs in 2015 with their characters preserved. **UNSOURCED** for an exhaustive versioned allocation table applicable to every input. The parser accepts unallocated office/activity/serial combinations and cannot distinguish the registrations that retained their spelling. [EHA/3948/2006, annex](https://www.boe.es/boe/dias/2006/12/28/pdfs/A46098-46100.pdf), [EHA/3482/2007, annexes XLII–XLIII](https://www.boe.es/buscar/act.php?id=BOE-A-2007-20637), [HFP/626/2023, art. 5 and annex IV](https://www.boe.es/diario_boe/txt.php?id=BOE-A-2023-14425), [HAP/2489/2014, additional provision 1](https://www.boe.es/eli/es/o/2014/12/29/hap2489).

- **Final letter and generation.** **SOURCED** for the letter. **UNSOURCED** for the arithmetic across issuances. Art. 41, the ministerial inventories and AEAT's national XML rule do not supply that arithmetic. A substituted letter can pass. The AEAT service manual illustrates a complete national value. The SIANE testing service assigns a CAE against the requesting certificate's NIF/CIF. Neither a public reserved generation range nor independent constructive arithmetic was established. [AEAT SILICIE v2, §5 worked exchange](https://www3.agenciatributaria.gob.es/static_files/common/internet/dep/aduanas/es/aeat/adsi/lico/documentacion/ws/v2/IESM5V2.pdf), [AEAT SIANE test procedure](https://sede.agenciatributaria.gob.es/Sede/impuestos-especiales-medioambientales/siane/informacion-tecnica.html).

Fixtures use synthetic fields, including historical and modern serial boundaries. Registrations can refer to an individual's excise activity. Typed framework fields support editing and persistence. No subject register was consulted. A structural match provides no evidence of allocation, registration, authorised goods, or the identity of a holder. Python 2.2's es.cae represents this issuer identity with different historical, allocation and alphabet coverage.

**Native generation.**

Modern Spanish CAE under the post-April-2005 layout with ES000, illustrated office 02 and activity DP, three decimal sequence digits and an opaque uppercase control. After ES00002DP draw 0–999 padded to three places and one A–Z offset 0–25. The serial and control are library-selected. No SIANE certificate-bound test registration, foreign SEED, historical CAE or excise authorisation is used. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="es-passport-provenance"></a>

## Spanish passport booklet numbers: qualified current-era and historical representations

`es.passport` · `Stdnum\ES\Passport`

`Stdnum\ES\Passport`
accepts **one, two or three uppercase ASCII letters followed by six decimal
digits**, preserving all letters and zeros. The three-letter form is explicitly
documented for the ordinary electronic passport's June 2009 numbering change;
the shorter historical booklet forms have separate Police evidence. Coverage
remains **PARTIAL**, including a separately recorded current 2015-generation
qualification gap. The API is **FORMAT_ONLY**, not a document-authentication,
allocation, national-checksum, identity or travel-eligibility service. TD3 and its
MRZ controls remain separate and unchanged.

The following publications were inspected on 13 November 2026. Grades apply to
the particular rule and document family, rather than to the whole country.

1. **Passport-number identity — SOURCED.** The Ministry of the Interior's
   [Real Decreto 896/2003, article 10(2)(a)](https://www.boe.es/buscar/act.php?id=BOE-A-2003-13978)
   identifies the ordinary passport's number as the booklet serial:
   “El número del pasaporte, que coincidirá con el de serie de la libreta.”
   This provision names the correct identifier, distinct from article 10(2)(b)'s
   personal identification number and article 10(2)(f)'s OCR lines. The decree was
   published 12 July 2003 and entered into force 13 July 2003. BOE's consolidated text
   reports its latest amendment published 25 June 2014; the consolidation itself is
   informative and links the original legal publications. Neither this article
   nor article 9's serial provision supplies a letter-allocation or checksum rule.

2. **June 2009 ordinary electronic shape — SOURCED within that generation.**
   The Council of the EU's [PRADO ESP-AO-04001](https://www.consilium.europa.eu/prado/en/ESP-AO-04001/index.html)
   names **PASAPORTE**, categoryA, ordinary document, first issued 14 August 2006.
   Its identity statement “Ordinary electronic passport (e-passport)” accompanies
   the express “new composition of the serial number: AAANNNNNN.” The change
   dates to 29 June 2009, phased in from 9 June 2009. The record was generated 1 July 2021.
   That is evidence for three letters plus six digits in the stated ordinary
   generation, not for all prior passports or every Spanish travel-document class.

3. **Historical one/two-letter booklet forms — CORROBORATED issuer statement.**
   [AEPD case E/06004/2014, page 4](https://www.aepd.es/documento/e-06004-2014.pdf)
   reproduces a Police response dated 31 October/4 December 2014. It explicitly
   discusses Spanish passports, distinguishes the DNI field from the booklet
   number, then states:
   “El número de libreta constituido por un número de seis cifras precedido por
   una, dos o tres letras según la fecha de expedición.”
   This is a published government record of the issuing Police's description,
   rather than an independently obtained complete historical issuance manual.
   The actual PDF was downloaded and extracted; the shape was read in the
   document, independently of the search excerpt. No issue-date boundaries or
   series alphabets for the one/two-letter forms are established. The API accepts
   their documented booklet representations without demanding an issue date.

4. **2015 generation — SOURCED identity/context; complete serial rules remain
   unqualified.** The current [Police passport description](https://www.dnielectronico.es/PortalDNIe/PRF1_Cons02.action?pag=REF_1080)
   names the ordinary Spanish passport and states that only model 3.0 has been
   issued by its offices since 2015. The obtained page carries site version
   `v.20260505`; this is not asserted to be its article-publication date.
   [PRADO ESP-AO-05001](https://www.consilium.europa.eu/prado/en/ESP-AO-05001/index.html)
   separately identifies the ordinary **PASAPORTE** model first issued 2 January 2015,
   in a record generated 1 July 2021. Its retrieved text does **not** state the
   serial grammar. Direct PRADO image retrieval received HTTP 403, so no 2015
   specimen number was visually qualified. The Ministry of Justice's *Manual de usuario
   DICIREG*, chapter 1, “Iniciación y Recepción”, identifies “Núm.Soporte” as
   “Pasaporte Nº” for ordinary and consular Spanish passports. Indexed text
   describes three letters followed by six digits. Both historical files on
   the Basque Government site returned HTTP 404 on 19 December 2026.

   - Edition 027, 9 January 2025, p. 94 (`Manual_Usuario_DICIREG_SP33_P01_V1.pdf`).
   - Edition 030, 15 June 2025, p. 95 (`manual-usuario-dicireg-01.pdf`).

   The indexed registration guidance provides context only. The original
   files and the complete 2015 serial rules remain unverified.
   Continued numbering is not inferred merely from the 2009 rule. This is an
   explicit open current-generation coverage risk, not a universal 2015 claim.

5. **Older identifier representation and other classes — bounded scope.**
   [Real Decreto 1064/1988, article 13](https://www.boe.es/buscar/doc.php?id=BOE-A-1988-21976)
   established a different passport-number field, equal to the holder's DNI in
   the ordinary case and distinct from the booklet serial. It provided special
   cases for residents abroad/minors lacking DNI. That instrument is repealed
   by the 2003 decree but remains evidence of those older documents; it is not
   silently rewritten as the modern booklet-number rule. DNI-equivalent older
   passport-number representations are outside this qualified booklet contract.
   PRADO's [ordinary-document index](https://www.consilium.europa.eu/prado/en/prado-documents/ESP/A/O/docs-per-type.html)
   also lists 2003 and 1989 models; their complete serial schemes were not
   established from its entries. Provisional/emergency, diplomatic, service,
   collective and other travel documents are not qualified by an ordinary-model
   description. The current [Real Decreto 1154/2024](https://boe.es/buscar/act.php?id=BOE-A-2024-24098)
   separately governs provisional passports/safe-conducts, replacing the 2013 act.
   No class is inferred from a serial that happens to overlap this envelope.

6. **Alphabet and allocation — UNSOURCED acceptance residual
   (`es-passport-alphabet-allocation`).** The sources name letters without
   enumerating every allocated series or an exhaustive letter alphabet. The
   qualified representation uses A–Z and 0–9; it admits I/O/X and leading/all-zero
   serials, with no prefix whitelist or guessed exclusions. Across the three
   widths this admits 18,278,000,000 lexical strings. Exact allocations, reservation,
   complete historical alphabet/class coverage and authenticity are unproved;
   acceptance can include unallocated or nonexistent numbers. Bare uppercase
   ASCII is preserved exactly. There is no case folding, trim, separator removal,
   Unicode/OCR repair, invented checksum or appended MRZ control. Requiring the
   structural shape can reject numbers outside the declared qualified subset.

No personal issuance lookup or population-wide check was available. Issued numbers outside the documented profile may be rejected.

**Generation**

The **LEXICAL_ONLY** Faker samples only the source-qualified **three-letter plus
six-digit** ordinary electronic envelope. It draws three independent A–Z letters,
then six decimal digits: nine portable RNG draws. The historical shorter forms
parse but are not generated. Its alphabet/allocation residual is the same explicit
lexical limitation above; it does not assert current 2015 issuance qualification.
Thirty-two independent Python seed anchors were authored .

Explicit seeds preserve global MT state; a null/omitted seed consumes the existing
one global seed draw. The optional clock is ignored. Generated numbers are not
guaranteed issued, unassigned, reserved, unique, nonpersonal or tied to a fictional
holder; they may coincide with real numbers. There is no lookup, allocation retry,
authenticity, expiry or travel-eligibility guarantee.

**Sensitive boundaries, integrations and comparison.**

String conversion and JSON return canonical text. Select the masked format for display. Explicit
`value()`, `compact()` and Raw formatting disclose exact strings. String conversion and JSON return canonical text. Select the masked format for display.

The actual inspected stdnum-js1.16.0 `src/es/passport.ts`, pinned commit
`c9b0b954ba054297733b887f875b4fefd9f8b38b`, accepts two or three **alphanumeric**
prefix characters plus six digits, and normalizes selected separators. It cites
Microsoft DLP and Wikipedia; these are comparison references, not issuing law.
It omits the seven-character historical booklet form and allows unsupported
numeric-prefix constructions. The identity mapping is therefore PARTIAL, with
no behavioral-parity claim or national checksum borrowed from an MRZ.

<a id="es-nss-provenance"></a>

## Spanish Social Security number (NSS/NAF)

`es.nss` · `Stdnum\ES\Nss`

**Encoded fields.** [BOE Appendix 1](https://www.boe.es/boe/dias/2021/09/02/pdfs/BOE-A-2021-14423.pdf) defines the NSS/NAF groups. `provinceCode(): string`, `assignedNumber(): string` and `checkDigits(): string` read two, eight and two digits respectively, including leading zeros. Special codes such as 99 prevent a universal geographic reading. The methods do not date the affiliation or verify the final pair.

Twelve ASCII digits, optionally slash-grouped as 2/8/2. All zeros are significant.

**PARTIAL.** The Tesorería General de la Seguridad Social assigns the NSS. Its public service says “El Número de la Seguridad Social identifica al ciudadano en sus relaciones con la Seguridad Social.” On first affiliation, the same number serves as the NAF. The person's DNI/NIE, contribution account number and the health service's patient identifier occupy different fields. A successful parse gives no information about affiliation, contributions, employment, health coverage or the holder. [TGSS, obtaining the number and affiliation](https://www.seg-social.es/wps/portal/wss/internet/InformacionUtil/44539/44084/44085?changeLanguage=es)

- **Representation.** **SOURCED.** The BOE instructions name NSS/NAF and specify “doce (12) dígitos”, then show `aabbbbbbbbcc`. The first two positions record the province, the middle eight the assigned number and the last two the control. The Spanish health-card regulation illustrates the printed 2/8/2 slash grouping. The validator accepts exactly those two ASCII spellings, preserving every zero in its compact twelve-digit result. TGSS settlement examples independently use twelve compact digits. [BOE, Appendix 1](https://www.boe.es/boe/dias/2021/09/02/pdfs/BOE-A-2021-14423.pdf), [RD 183/2004, Annex I specimen](https://www.boe.es/buscar/act.php?id=BOE-A-2004-2591&p=20240918&tn=0), [TGSS settlement specifications](https://www.seg-social.es/descarga/es/187653).

- **Issuance history.** **SOURCED** for the RED affiliation field. TGSS describes `PP0` plus nine digits for issue before March 1992 and `PP1` plus nine for issue after that date. Its CFA field 820 accepts initial province 1–56. The MCVL's original affiliation data also identify special codes 53 (historical Ferrol), 56 (Vilagarcía) and 99 (central services). Its missing-data representation 00 describes the extract. The official card specimen itself starts with 58. These sources have different populations. **UNSOURCED** for universally rejecting any two-digit province or third digit in all NSS/NAF records. [TGSS RED common format 3](https://www.seg-social.es/wps/wcm/connect/wss/5ea55528-65e5-491a-8623-f83fcd0fb77b/Indice%20Tablas%20y%20Formatos%20Comunes_2019-07.pdf?MOD=AJPERES), [TGSS CFA fields 810–840](https://www.seg-social.es/wps/wcm/connect/wss/75cfe144-9144-455e-a5cd-1b654b299a49/Mensaje%2BCFA.pdf?MOD=AJPERES), [TGSS MCVL, 14 September 2026, §1.006](https://www.seg-social.es/wps/wcm/connect/wss/320b09c6-dc33-42be-b532-08880e618742/MCVLGuia20180725.pdf?MOD=AJPERES).

- **Control.** **SOURCED** for the presence of two decimal control positions. **UNSOURCED** for a modulus, historical padding or serial boundary that would justify rejecting an otherwise conforming NSS across issue periods. The validator accepts all control pairs. Typing errors and unallocated numbers can therefore pass. Shorter source records and undocumented displays can fail. [BOE field definition](https://www.boe.es/boe/dias/2021/09/02/pdfs/BOE-A-2021-14423.pdf), [TGSS RED common format 3](https://www.seg-social.es/wps/wcm/connect/wss/5ea55528-65e5-491a-8623-f83fcd0fb77b/Indice%20Tablas%20y%20Formatos%20Comunes_2019-07.pdf?MOD=AJPERES).

The fixture corpus uses synthetic boundaries and official specimen data. No personal assignment oracle was used. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.**

Spanish RED post-March-1992 NSS/NAF spelling using province 01, leading serial digit 1, seven other serial places and two opaque controls. After 011 draw 0–9999999 padded to seven places and 0–99 padded to two. The remaining serial and control pair are library-selected. No affiliation or rule for historical or special provinces is certified. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

[source-1]: https://www.boe.es/boe/dias/2009/11/30/pdfs/BOE-A-2009-19040.pdf
[source-2]: https://www.boe.es/buscar/act.php?id=BOE-A-2007-15984
[source-3]: https://www.oecd.org/content/dam/oecd/en/topics/policy-issue-focus/aeoi/spain-tin.pdf
[source-4]: https://portal.seg-social.gob.es/wps/portal/importass/importass/Categorias/Altas,+bajas+y+modificaciones/Altas+y+afiliacion+de+trabajadores/Solicitar+el+numero+de+la+Seguridad+Social
[source-5]: https://www.boe.es/buscar/act.php?id=BOE-A-2008-3580

## Related excise and supply-point fields

The [CAE transition](#es-cae-provenance) on 1 April 2005 gives `Cae::toModern(): Cae` its ES000 prefix rule. `toHistoricalCandidate(): ?Cae` keeps the final eight positions only if the historical decimal serial fits. This cannot date a registration. Retain the source to distinguish the two spellings.

The preamble of [Royal Decree 87/2005](https://www.boe.es/buscar/doc.php?id=BOE-A-2005-1572) identifies the operator's “número de impuestos especiales” as “en España, el citado CAE”. [Order HAC/66/2024, p. 11](https://www.boe.es/boe/dias/2024/02/02/pdfs/BOE-A-2024-1990.pdf#page=11) pairs CAE and SEED. Only use `toExciseOperatorCandidate(): ?Excise` for a known operator. It returns `null` on the eight-character layout. On the [EU excise object](eu.md#eu-excise-provenance), `toSpanishCae(): ?Cae` requires the full modern national layout. Both preserve the complete spelling. An establishment code can fit the same envelope. Neither method checks the operator's role or SEED status.

For [CUPS](#es-cups-provenance), `toBaseCups(): Cups` returns the first twenty positions. Keep the original extension for reassembly. `withExtension(string $extension, CupsProfile $profile): ?Cups` adds or replaces two uppercase ASCII letters or digits. Malformed components raise `InvalidArgumentException`. The chosen target profile checks the complete result and returns `null` if it fails. In particular, Electricity rechecks the control letters as well as the point and role. A twenty-character field alone cannot establish the sector or metering role.

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Stdnum\ES\Cae;
use Stdnum\ES\Cups;
use Stdnum\ES\CupsProfile;

$current = (new Cae('01C1007Q'))->toModern();
echo $current->value(), PHP_EOL; // ES00001C1007Q
$base = new Cups('ES1234123456789012JY');
$meter = $base->withExtension('0F', CupsProfile::Electricity);
var_dump($meter?->toBaseCups()->value() === $base->value()); // bool(true)
```
