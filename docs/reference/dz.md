# Algeria

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Algerian code postal](#dz-code-postal-provenance)
- [Algerian numéro d’identification fiscale](#dz-nif-provenance)
- [Algerian ordinary passport number](#dz-passport-provenance)

<a id="dz-code-postal-provenance"></a>

## Algerian code postal

`dz.code_postal` · `Stdnum\DZ\CodePostal`

`dz.code_postal` represents the Algerian code postal.

Executive Decree 19-258 of 28 September 2019 defines the geographic delivery-office field broadly in article 2. Its national preprinted-envelope annex specifically requires a “code postal de cinq (5) chiffres”. The UPU Algeria sheet also names the “Postcode” and requires “5 digits to the left of the locality name.” It maps 40304 to the wilaya and delivery area, and 16027 illustrates a different internal division for Algiers. Five contiguous ASCII digits are **SOURCED** for the domestic numeric field. [Journal officiel article 8 postal code print standard](https://www.joradp.dz/FTP/jo-francais/2019/F2019060.pdf) · [UPU country addressing sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/dzaEn.pdf)

The general definition mentions alphanumerics, but it does not specify an additional national alphanumeric representation or give an issued example of one. No ceiling inferred from a dated wilaya count is enforced. The Faker draws 16000–16099, retaining the 160 prefix of the Ministry address on the UPU sheet. Allocation, administrative boundary changes and locality-to-code matching remain unchecked.

<a id="dz-nif-provenance"></a>

## Algerian numéro d’identification fiscale

`dz.nif` · `Stdnum\DZ\Nif`

**Encoded fields.** `usesSubdivisionFormat(): bool` identifies the twenty-digit layout for a separately registered subdivision. It returns `false` on all accepted fifteen-digit spellings. The [CNRC NIF guidance](https://cnrcinfo.cnrc.dz/numero-didentification-fiscale-nif/) says “vingt (20) positions” for a “démembrement”. The layout alone supplies neither a verified parent NIF nor a particular establishment category. The three-digit census ordinal belongs to a different field.

**PARTIAL.** The Direction générale des impôts assigns the NIF. Articles 41–42 of the Finance Act for 2006 identify its tax-register purpose and replace tax-code references to the NIS. The statistical NIS, commercial registration, personal NIN and numéro d’article fiscal remain separate issuing fields. CNRC lists eight taxpayer categories, including natural persons, domestic and foreign bodies, administrative entities, liaison offices, associations and diplomatic bodies. Initial DGE card issuance in 2007 was followed by wider coverage. The DGI documentation distinguishes tax registration and formal authentication. No authentication service was used. [Finance Act 2006, arts. 41–42](https://www.joradp.dz/FTP/jo-francais/2005/F2005085.pdf), [CNRC description, archived original][source-1], [DGI tax file instructions](https://www.mfdgi.gov.dz/fr/professionnels/nouveau-contribuable-fr/ouvrir-dossier-fiscal)

- **Principal and branch.** **SOURCED.** CNRC states “le NIF comporte quinze (15) positions” and “vingt (20) positions” for a separately registered subdivision of a legal or administrative entity. This includes qualifying units, secondary establishments and branches. The ONS illustrates a decimal principal NIF with a leading zero. Cargo operators document a numeric 20-position tax-identification field in their customs instructions. Preserve all positions, including zeros, and never expand 15 into 20 or split out an invented branch sequence. Coverage describes the number supplied. A numeric match alone cannot establish a branch or class. [CNRC original](https://cnrcinfo.cnrc.dz/numero-didentification-fiscale-nif/), [ONS 2011 economic census manual, D4][source-2], [Swissport Algérie customs instructions](https://www.lufthansa-cargo.com/documents/20184/44968626/ALG%2BCUSTOMS_01Jul2025.pdf/8f474628-5584-5deb-689e-31c7df9498a2?download=true&t=1751537690418&version=1.0).

- **Presentation.** **SOURCED.** ONS D4 illustrates 1–3–2–7–2 groups using spaces for the principal NIF. The Housing Ministry prints its NIF in space-separated 4–3–2–4–2 groups. The Tébessa provincial urbanism directorate prints 4.4.5.2 decimal groups in its 2026 notice. Accept these three exact layouts alongside compact digits. Additional punctuation or mixed separators leave the supported presentations. [ONS manual, D4][source-2], [Housing Ministry tender N°09/2025](https://www.mhuv.gov.dz/wp-content/uploads/2025/Appel-Offre/Avis_N09_2025_Fr.pdf), [Tébessa directorate, tender 16/DUAC/2026](https://algerie54.dz/wp-content/uploads/2026/03/ALGERIE-54-2623001742-FR.pdfRR_.pdf).

- **Census unit reference.** **SOURCED** as an ONS reporting convention. D4 separately illustrates NIS and NIF. In the NIF section it joins the company's 15 positions to a three-place unit ordinal in the 2011 census return. No DGI issuance instruction establishes this survey composition as a standalone 18-digit fiscal registration. An old return may therefore need the principal NIF or the actual establishment certificate. The unrelated 18-position NIS variant cannot supply a fiscal rule. [ONS manual, pp. 15–16][source-2], [CNRC branch scope][source-1].

- **Allocation and control.** **UNSOURCED** for class prefixes, position meanings and a universal checksum. CNRC says the structure varies by taxpayer category. The Act, CNRC material and ONS instructions do not describe an exhaustive algorithm. A wrong terminal, unallocated series or same-shape statistical number can pass. The port does not infer a particular century, birth data or establishment from the digits. [CNRC description][source-1].

Independent fixtures use synthetic principals, branches, leading zeros, supported spaces and dots and malformed near-misses. No private taxpayer, issued branch certificate or personal existence oracle was queried. The available sources cannot establish absence of false negatives across all historical issues. String conversion and JSON return canonical text. Select the masked format for display. No authority-defined reserved Faker range was established.

The LEXICAL_ONLY Faker draws eight and seven zero-padded decimal positions to form the fifteen-position principal field. CNRC identifies this width, and the ONS D4 illustration includes a leading zero. No taxpayer class, branch identity, census unit ordinal or unverified control is encoded.

<a id="dz-passport-provenance"></a>

## Algerian ordinary passport number

`dz.passport` · `Stdnum\DZ\Passport`

**PARTIAL / FORMAT_ONLY, 25 November 2026.** `dz.passport` accepts seven, eight or nine contiguous ASCII decimal digits. The canonical representation retains all positions, including leading zeros. Length alone cannot date a passport.

- **1969 national passport.** The Interior Minister's order of 27 June 1969 lists the passport number and its series separately on the cover page. The later seven-digit rule has no established application to this earlier design. [Official Gazette, pp. 557–558](https://www.joradp.dz/FTP/jo-francais/1969/F1969059.PDF).

- **1979 and 1995 specifications.** **SOURCED** seven digits. The 17 November 1979 order names the *passeport ordinaire*. Article 5 says the “numéro du passeport” “compte 7 chiffres”; the number is perforated on the leaves. Article 17 of the 9 December 1995 order describes the perforated “numérotage du passeport” and specifies “Chaque numéro comporte sept chiffres”. Pre-2 January 1996 books were subsequently withdrawn. Validation of their historical syntax carries no travel-validity implication. [1979 order, art. 5](https://www.joradp.dz/Jo6283/1980/004/FP53.pdf), [1995 order, art. 17, printed p. 8](https://www.joradp.dz/FTP/JO-FRANCAIS/1996/F1996014.pdf), [withdrawal order of 5 November 2000](https://www.joradp.dz/FTP/JO-FRANCAIS/2001/F2001002.pdf).

- **Extended 1995 series.** **SOURCED** eight digits. The 21 October 2002 amendment to article 17 authorizes “un numéro à huit (8) chiffres” once the seven-digit sequence is exhausted. The amendment supplies a transition condition. The date on which the last seven-digit number was used is unknown. [Official Gazette, printed p. 13](https://www.joradp.dz/FTP/jo-francais/2002/F2002075.PDF).

- **Biometric book.** **SOURCED** for the field. The orders of 26 December 2011 set circulation for 5 January 2012. Technical article 6 identifies the number perforated on pages 3–28 and article 11 places “le numéro du passeport” on the right of the visual data page. The NIN, ordinary type P, diplomatic DP and service PS are separate fields. PRADO describes the ordinary 28-page model, with its exact first-issue day uncertain. The 2014 travel law delegates technical characteristics to regulations and changes validity. Its validity periods supply no numbering rule. [2011 orders, printed pp. 44–46](https://www.joradp.dz/FTP/JO-FRANCAIS/2012/F2012001.pdf), [PRADO DZA-AO-01001](https://www.consilium.europa.eu/prado/en/DZA-AO-01001/index.html), [law 14-03, arts. 4 and 8](https://www.joradp.dz/FTP/jo-francais/2014/F2014016.pdf).

**CORROBORATED** nine decimal digits for the biometric profile
(`dz-passport-biometric-digits`). The Interior Ministry's public diagram labels
the visual field “Numéro de passeport” and shows nine decimal positions. The
NIN has its own label. The blank national-card application takes up to nine
characters in its biometric passport field. A maximum alone cannot prescribe
the alphabet or exact length. The national Hajj Office's published answer
identifies the upper-right number, also perforated in the book, and specifies
nine digits. Danske Bank independently gives “Algerian Passport Number” and
the template `999999999`. The bank's template and the cited issuing documents
ground the synthetic width and alphabet fixtures. The PRADO visual image has
its field redacted. No putative holder number from the Ministry diagram is a
public test vector.
[Ministry instructions](https://passeport.interieur.gov.dz/Fr/DemandeCNIBE_Fr/Demande),
[issuer diagram](https://passeport.interieur.gov.dz/fr/Images/PSP_Help1.gif),
[Hajj Office FAQ as reproduced in Echorouk](https://www.echoroukonline.com/في-33-نقطة-هكذا-يتم-التسجيل-في-البوابة-ال),
[Danske Bank, p. 1](https://danskebank.fi/-/media/pdf/danske-bank/fi/en/national-identifier-list-final.pdf).

**UNSOURCED** for wider alphanumeric, emergency and archival families, allocation
ranges, removable separators and national check digits. The union can accept
unissued or unrelated numbers and can refuse genuine numbers outside the
qualified ordinary families. No personal-population reality check was available.

The **LEXICAL_ONLY** Faker draws seven digits under the historic ordinary
specification. It assigns no issue date and makes no claim of nonassignment,
uniqueness, authenticity or travel eligibility. String conversion and JSON return canonical text. Select the masked format for display. Typed framework fields support editing and persistence.

[source-1]: https://web.archive.org/web/20231211003826id_/https://cnrcinfo.cnrc.dz/numero-didentification-fiscale-nif/
[source-2]: https://www.ons.dz/IMG/pdf/Instruction_au_recenseur_version_francaise-2.pdf
