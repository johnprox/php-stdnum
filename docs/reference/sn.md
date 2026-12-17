# Senegal

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

- [Senegalese enterprise and association identification number](#sn-ninea-provenance)
- [Senegalese ordinary passport, six-digit historical series](#sn-passport-provenance)
- [Senegalese postal code](#sn-code-postal-provenance)

<a id="sn-ninea-provenance"></a>

## Senegalese enterprise and association identification number

`sn.ninea` · `Stdnum\SN\Ninea`

**Layout and key.** `hasModernLayout(): bool` identifies the nine-digit
2012 layout. It returns false for the seven-digit 1995 layout. Each
decree's article 8 places the key at the right edge. `getCheckDigit(): string`
returns that digit as supplied. No padding, key verification, establishment
code, category or actual issuance date follows.

Seven decimal digits in the 1995 edition or nine in the 2012 edition. Leading zeros remain significant. The final digit is a key. Separate COFI and NINET fields are outside this profile.

**PARTIAL.** Senegal’s national statistical agency (ANSD) administers the national enterprise and association register through the Centre national d'identification. Decree 2012-886 calls the identifier “numéro d’identification national des entreprises et associations”. Articles 1–2 include natural persons carrying on business, associations, public bodies and other economic units. The Company and Tax facets cover economic registration and the use of this identifier by the tax administration. No incorporated status is inferred from either facet. [Decree 2012-886, Journal officiel 6686, pp. 1151–1153](https://www.archives.sn/docs/journal-officiel/JO-6686-du-15-septembre-2012), [DGID registration form](https://monespaceperso.dgid.sn/create_account).

- **Historical registration.** **SOURCED.** Decree 95-364 art. 8 describes the NINEA as “composé de sept chiffres” and identifies the last digit as a key. Under that edition a three-position establishment sequence appended to the NINEA formed a ten-position NINET. The 1995 text replaced the original 1986 decree and was itself replaced in 2012. A seven-place input stays seven places. Padding it to nine could change the identity. [Journal officiel 5643, decree 95-364](https://www.vie-publique.sn/documents/2939/JO-5643-du-15-juillet-1995), [government reproduction, art. 8](https://bo.senegalservices.sn/storage/texte_references/T-ninea.pdf).

- **Modern registration.** **SOURCED.** Article 8 of the 2012 decree says “Il est composé de neuf chiffres, le dernier à droite étant le chiffre clé.” The economic unit itself has nine decimal positions. Its establishment NINET has thirteen positions, formed by appending a three-digit order and a separate key. The DGID registration form calls for the nine-digit NINEA and carries COFI in another field. Accept compact decimal text, preserving leading zeros. Rejecting a combined string requires callers to supply the base field separately. RCCM is the separate commercial register. [Decree 2012-886, art. 8](https://www.archives.sn/api/fichiers/dab35560-312d-4c10-a898-6b555ce97265), [DGID form, NINEA and COFI](https://monespaceperso.dgid.sn/create_account).

- **Key, allocation and history.** **UNSOURCED** for the two editions' control equations, an early allocation table, class-specific ranges, and historic conversion rules. Both art. 8 texts name the key without specifying its calculation. The primary register and tax materials do not establish a common constructive domain. A mistyped last digit, fictitious serial or fragment of a longer field can pass. Allocation is unchecked. [Historical art. 8](https://bo.senegalservices.sn/storage/texte_references/T-ninea.pdf), [current art. 8](https://www.archives.sn/api/fichiers/dab35560-312d-4c10-a898-6b555ce97265).

The two enacted issuing rules, the survey's historical seven-place instruction and the DGID field supply the documentary tests. Personal existence and cross-period issuance were not tested. Public fixtures contain synthetic constructions only. String conversion and JSON return canonical text. Select the masked format for display. Python 2.2's sn.ninea covers an overlapping historical branch and accepts additional presentation and COFI forms. [ANSD 2007 RNEA survey, NINEA field instructions](https://anads.ansd.sn/index.php/catalog/5/variable/V47?print=1)

**Native generation.**

Nine-place NINEA under the 2012 edition, with eight decimal body positions and a lexical key. Draw 0–99999999 padded to eight places, then 0–9 for the key. The 1995 seven-digit number and NINET are outside generation. The library varies the body and does not calculate the key. [Synthetic fixture policy and collision limits](../development/architecture.md#deterministic-generation-and-time)

<a id="sn-passport-provenance"></a>

## Senegalese ordinary passport, six-digit historical series

`sn.passport` · `Stdnum\SN\Passport`

**PARTIAL / FORMAT_ONLY.** `sn.passport` accepts six ASCII decimal digits for the ordinary booklet described by Ministerial Order 8544 of 7 September 1993. The LEXICAL_ONLY Faker draws six decimal positions for this historical series.

- **Identity, length and decimal positions.** **SOURCED.** The order is entitled “portant description du passeport ordinaire”. Article 1 names the Direction de la Police des Étrangers et des Titres de Voyage. Article 2 says “Le numéro du passeport est séquentiel à six chiffres”. The same number appears in black on the first flyleaf and is perforated through the inner pages. This is the number of the black 32-page book. Leading zeros are significant in its fixed-width representation. [Journal officiel 5545, pp. 341–342, arts. 1–2](https://www.vie-publique.sn/docs/d98d44b7-2000-40cd-9086-612d436a7344/JO-5545-du-02-octobre-1993.pdf).

- **Historical applicability.** **SOURCED for the design, UNSOURCED for the changeover days.** The order replaced the 4 August 1987 description. Article 12 leaves both the effective day and the end of parallel issuance under the earlier order as `00.00.93` in the published text. The Canadian IRB records Senegalese Foreign Affairs guidance on the ordinary four-year, extendable passport in 2006, without giving its numbering. An issue date cannot identify the six-digit family. [Journal officiel, art. 12](https://www.vie-publique.sn/docs/d98d44b7-2000-40cd-9086-612d436a7344/JO-5545-du-02-octobre-1993.pdf), [IRB, 2006](https://www.irb-cisr.gc.ca/en/country-information/rir/Pages/index.aspx?doc=450748).

- **Constructive subset.** **SOURCED for six decimal places in a sequential serial.** Generation samples the lexical space. The sequence's start, end, skipped values and assignment state are **UNSOURCED**. No zero value or other numeric range is excluded.

PRADO dates SEN-AO-03001 to 2007. Its printed “N° Passeport / Passport No.” contains A followed by eight zeros. Type P and the longer personal number appear in separate fields. The Court of Accounts identifies the ordinary issuer as DPETV and distinguishes the Foreign Ministry's diplomatic and service passports. Its proposal to use the NIN as the ordinary passport number was a recommendation. The Senegalese embassy's later biometric renewal instructions also distinguish the previous passport from evidence of national registration. The single A example supplies no complete ordinary prefix or allocation specification, and the examined sources do not establish a nine-decimal ordinary profile. Both proposed nine-position forms are outside this contract. [PRADO ordinary model](https://www.consilium.europa.eu/prado/en/SEN-AO-03001/index.html), [printed field](https://wayback.archive-it.org/all/20190330055359/https://www.consilium.europa.eu/prado/images/95974.JPG), [Court of Accounts, 2009, §§2.5.3–2.6](https://www.courdescomptes.sn/wp-content/uploads/2017/04/Rapport-public-2009.pdf), [Embassy in Germany](https://botschaft-senegal.de/services-consulaires/passeport-senegalais/).

**Open risk.** A genuine later book can fail, including the recorded 2007 spelling. Other six-digit references and unallocated serials pass. Earlier families, national check digits and removable separators are unqualified. No historical holder-population check was available. String conversion and JSON return canonical text. Select the masked format for display. Explicit canonical disclosure preserves all six digits. Neither parsing nor generation indicates issuance, authenticity, holder identity, uniqueness, expiry or fitness for travel.

<a id="sn-code-postal-provenance"></a>

## Senegalese postal code

`sn.code_postal` · `Stdnum\SN\CodePostal`

`sn.code_postal` identifies the national postal-routing field. La Poste du Sénégal answers its code postal question with “Le code postal est une suite de 5 chiffres” and maintains a domestic office lookup. The UPU identifies the five positions as routing area, delivery office and delivery area. Its home, counter, P.O. box and neighbourhood postal-box examples include 12500, 10000, 27000, 46024 and 16556. [UPU, February 2015](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/senEn.pdf) · [La Poste du Sénégal, FAQ 27](https://www.laposte.sn/faq/) · [La Poste du Sénégal, office directory](https://www.laposte.sn/services/code-postal-senegal/)

**SOURCED** for the following structural domain. Five contiguous ASCII digits. Canonical text preserves every position. Office, route and distribution-area assignments are unchecked. The box number itself remains a separate address component.

**Generation.** Generate 12500–12599, a lexical subset of the Dakar routing example. One inclusive seeded draw is independent of the clock. A generated value can coincide with an assigned code. Assignment, address matching and deliverability are unchecked.
