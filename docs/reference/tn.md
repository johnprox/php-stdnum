# Tunisia

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Tax, business and historical identifiers in Asia and Africa](../guide/asia-and-africa.md)

- [Tunisian code postal](#tn-code-postal-provenance)
- [Tunisian matricule fiscal](#tn-mf-provenance)
- [Tunisian ordinary passport, one letter and six digits](#tn-passport-provenance)

<a id="tn-code-postal-provenance"></a>

## Tunisian code postal

`tn.code_postal` · `Stdnum\TN\CodePostal`

`tn.code_postal` represents the Tunisian code postal.

The UPU Tunisian sheet names the “Postcode” and specifies “4 digits to the left of the locality name.” The diagram relates the positions to governorate and delivery office. The sheet prints 1002 for Tunis Belvédère, 8170 for Bou Salem and 3100 for Kairouan. The Tunisian national observatory’s “Codes postaux” annex independently gives 2032 and 2036 for Ariana localities. Four contiguous ASCII digits are **SOURCED**. [UPU country addressing sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/tunEn.pdf) · [National Observatory annex XII postal examples](https://www.onmne.tn/wp-content/uploads/2024/11/23-VHC-Circulaire-60-12_Annexe-XII-Codes-postaux.pdf)

A locality without an office may use the routing office’s code. For private boxes the sheet lists the box number separately from the postcode. The office and locality lists give allocations, not a universal rejecting rule for the first digit or a historical format migration. The Faker draws 1000–1099 within the illustrated Tunis prefix. It can produce an unallocated code.

<a id="tn-mf-provenance"></a>

## Tunisian matricule fiscal

**Related fields.** The [supplier diagram](../guide/asia-and-africa.md#business-records-and-fixtures) calls for VAT and category letters plus an establishment number. Keep those fields before calling `toRegistrationCore()`. A declaration omitting the VAT letter cannot reconstruct the supplier spelling on its own.

`tn.mf` · `Stdnum\TN\Mf`

**Encoded fields.** `registrationNumber(): string` returns all seven canonical digits and `fiscalKey(): string` the following uppercase letter. On the full supplier form, `vatCode(): ?string`, `categoryCode(): ?string` and `establishmentNumber(): ?string` read the [Finance Ministry supplier diagram, p. 8][source-1] fields “Code TVA”, “Code Catégorie” and “N° établissement secondaire”. The last field keeps all three digits, even `000`. The three optional methods return `null` on a registration core. These codes do not prove VAT enrollment or establishment status.

A fiscal registration core or full supplier field. Uppercase the letters, left-pad the registration body to seven and retain the complete suffix when present.

**PARTIAL.** Tunisia's Ministry of Finance names the tax registration in its fiscal-card and supplier filing instructions. Individuals and entities use it. A supplier's complete fiscal identity includes its establishment. Reporting also uses a shorter registration core which can be represented without inventing the omitted fields. Each form preserves its own canonical length. The taxpayer's CIN, residence card, business licence, and the establishment's three-digit component alone identify different things. [Finance Ministry supplier specification, pp. 7–8][source-1], [client filing specification, pp. 7–8](https://www.finances.gov.tn/sites/default/files/2019-08/cah_charg_dep_fact.pdf)

- **Complete fiscal identity.** **SOURCED.** The supplier specification identifies the field as “Matricule fiscal d’un fournisseur” and states “Le matricule fiscal comprend 13 caractères”. Its diagram specifies seven numeric registration places, one fiscal key, a VAT code, a taxpayer category and three numeric establishment places. Preserve this order and every establishment digit, including 000. The older client specification also shows the five groups. [Supplier specification, pp. 6–8][source-1], [client specification, p. 8](https://www.finances.gov.tn/sites/default/files/2019-08/cah_charg_dep_fact.pdf).

- **Registration core.** **SOURCED.** The 2023 bank reporting specification describes “Matricule fiscal de la banque (composé de 7 chiffres et une lettre clé)”, gives a leading-zero example, and illustrates an abbreviated numeric body in the account-holder field. Canonicalize to seven digits and one uppercase letter. Never append inferred VAT, category or establishment values. The supplier declaration separately projects twelve positions by omitting the VAT field. The 2023 employer instructions refer to twelve places in their prose but show thirteen positions in the beneficiary diagram. The parser does not fabricate a VAT letter from either projection. [Bank specification, pp. 6, 15–16 and 24](https://www.finances.gov.tn/sites/default/files/2023-01/cahier%20des%20charges%20-ComptesBancaires_FichierInitial_V1.1-12-01-2023.pdf), [employer specification, beneficiary and declarant diagrams](https://www.finances.gov.tn/sites/default/files/2024-08/EMPCCA_23.pdf).

- **Padding, separators and case.** **CORROBORATED** for the supported presentation grammar. Numeric receiving fields are right-aligned and zero-filled. The Industry Ministry's dated publication labels its column “MATRICULE FISCAL” and shows compact, slash-delimited, partially delimited, spaced, mixed-case and abbreviated bodies. In the complete form allow a single ASCII slash or space only at each of the four component boundaries. Expand a one-to-seven-digit body with leading zeros and uppercase the ASCII field letters. In the short form accept adjacent body and key. Some other typography remains outside this bounded transcription grammar. [Supplier specification, general remarks p. 7][source-1], [published industry list](https://www.tunisieindustrie.gov.tn/upload/induscorona.pdf).

- **Control and class allocations.** **SOURCED** for field positions and bank-specific restrictions. **UNSOURCED** for universal rejection by a key equation, class alphabet or establishment/category combination. The bank's own sending identity has a restricted key alphabet, five VAT codes, four categories and 000. The published industry fields include other regime/category letters and establishments. Applying the bank's sending schema nationwide would lose documented presentations. Keeping all ASCII letters also accepts unassigned codes and wrong control letters. [Bank specification, p. 24](https://www.finances.gov.tn/sites/default/files/2023-01/cahier%20des%20charges%20-ComptesBancaires_FichierInitial_V1.1-12-01-2023.pdf), [published industry list](https://www.tunisieindustrie.gov.tn/upload/induscorona.pdf).

Ministry forms and the offline published table supply reality evidence. Personal-record existence, current registration, tax and licence status remain untested. Synthetic fixtures cover alternate case, leading-zero bodies, both canonical widths, establishment preservation and out-of-position delimiters. The reviewed specifications supply no nationwide forward key construction. String conversion and JSON return canonical text. Select the masked format for display.

**Native generation.**

Short Tunisian matricule fiscal with a seven-place decimal body and an opaque uppercase fiscal key. Draw 0–9999999 padded to seven places, then an offset 0–25 in A–Z. The library uses the short form and all uppercase letters. Bank-specific control alphabets, VAT status, category and establishment fields are outside this sample. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="tn-passport-provenance"></a>

## Tunisian ordinary passport, one letter and six digits

`tn.passport` · `Stdnum\TN\Passport`

**PARTIAL / FORMAT_ONLY.** `tn.passport` accepts one uppercase ASCII letter followed by six ASCII decimal digits. The LEXICAL_ONLY Faker fixes Y and draws the six digits. Canonical disclosure preserves each digit, including leading zeros.

- **Ordinary issuing authority.** **SOURCED.** Article 12 of Law 75-40, as replaced by Organic Law 2024-23, identifies the Minister of the Interior as the ordinary issuer. Tunisia's Office des Tunisiens à l'étranger publishes the ministry's application for a “جواز سفر عادي” (ordinary passport). The national identity card number and the old passport references are distinct fields. [Official gazette in French, art. 1](https://natlex.ilo.org/dyn/natlex2/natlex2/files/download/116903/TUN-116903.pdf), [ordinary application, p. 1](https://ote.nat.tn/wp-content/uploads/2021/12/formulaire_passeport_ar.pdf).

- **One letter and exactly six decimals.** **SOURCED.** In the administration-only section of the ordinary form, “رقم الجواز الجديد” (new passport number) has seven explicit boxes. The first is labelled “Lettre” and the following six “Chiffres”. The PRADO ordinary edition introduced on 1 September 2003 shows the fictitious surname SPECIMEN and `Y777777` under “Passport N°”. Type P and the national identity number have separate labels. The MRZ adds padding and its own control. [Application, p. 1, lower left](https://ote.nat.tn/wp-content/uploads/2021/12/formulaire_passeport_ar.pdf), [PRADO model](https://www.consilium.europa.eu/prado/en/TUN-AO-01001/index.html), [biodata specimen](https://wayback.archive-it.org/all/20190330060231/https://www.consilium.europa.eu/prado/images/90145.JPG).

- **Uppercase ASCII letter repertoire.** **CORROBORATED.** Danske Bank labels the receiving field “Tunisian Passport Number” and shows `X999999`. Its template agrees with the ministry form and uppercase Y specimen. The envelope accepts other uppercase series without asserting their allocation. A seven-decimal suffix has no independent qualification here. [Receiving template, p. 11](https://danskebank.fi/-/media/pdf/danske-bank/fi/en/national-identifier-list-final.pdf).

- **Construct Y plus six decimals.** **CORROBORATED** for lexical generation. The ordinary specimen supplies Y and the independent issuing form supplies all six decimal positions. No serial range or control is imposed.

**Historical limits and exposure.** The 2024 amendment provides for an electronic chip. Article 6 retains previously issued machine-readable passports until replacement under a ministerial programme. Those provisions supply no date-to-series mapping or positional rule for a new biometric booklet. No earlier exhaustive allocation, diplomatic or service series, national control or removable separators were qualified. An unallocated letter or number may pass, and a genuine unqualified edition can fail. No population-level existence check was available. String conversion and JSON return canonical text. Select the masked format for display. The parser and Faker establish neither issuance, nonassignment, uniqueness, holder identity nor travel validity. [Official gazette, arts. 3 and 6](https://natlex.ilo.org/dyn/natlex2/natlex2/files/download/116903/TUN-116903.pdf).

[source-1]: https://www.finances.gov.tn/sites/default/files/2019-08/cc_bon_commandes_new.pdf
