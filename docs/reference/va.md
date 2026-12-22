# Holy See (Vatican City State)

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope)

<a id="va-passport-qualification"></a>

## Vatican City ordinary passport number qualification remains blocked

**Source gap.** The library has no national validator or Faker for VA passports.
Ordinary Vatican City State passports were investigated separately from Holy
See diplomatic/service documents, including the generation first issued
**18 December 2025**. The acquired official descriptions identify these documents
and their type-code change; they do not qualify an exhaustive national-number
grammar or a justified lexical Faker output domain.

**Sources, source identity and generation limits.**

The publications below were inspected on 17 November 2026. They contain document specimens. No personal register was queried.

1. **Issuer distinction — SOURCED.** The official
   [e-passport site](https://epass.vatican.va/) separates Holy See diplomatic,
   service and temporary-service documents from Vatican City State ordinary
   documents. The acquired [general information](https://epass.vatican.va/VAT_passports_gen_info.pdf)
   explicitly says: “The Vatican City State has an electronic ordinary passport.”
   It assigns centralized ordinary issuance to the Governorate; the Holy See
   Secretariat issues the other classes. Both entities use ICAO VAT. Shared
   ICAO coding is not shared passport-number allocation authority.

2. **2005 PRADO generation — CORROBORATED context only.**
   [VAT-AO-01001](https://www.consilium.europa.eu/prado/en/VAT-AO-01001/index.html)
   identifies ordinary Vatican City travel documents, first issued
   approximately 1 January 2005, and no longer valid after approximately
   30 December 2013. It supplies no independently qualified exhaustive number
   rule. A model/version code such as `01001` is not a national passport number.

3. **2013 generation — SOURCED issuer model, incomplete number grammar.**
   [VAT-AO-01003](https://www.consilium.europa.eu/prado/en/VAT-AO-01003/index.html)
   records 15 October 2013. The actual issuer's
   [2013 ordinary-passport sheet](https://epass.vatican.va/VATOrdinarypassport2013.pdf)
   was acquired and page 1 visually inspected; its heading identifies the
   ordinary passport. Its illustrative number `KK0000000` witnesses only that
   specimen. The sheet supplies no exhaustive allowed alphabet, prefix
   allocation, serial range or national control. The issuer summary gives
   this model's issue period through 30 September 2020 and separately identifies
   fingerprint-chip use from 1 November 2016, without a numbering rule.

4. **2020 generation — SOURCED issuer model, incomplete number grammar.**
   [VAT-AO-01004](https://www.consilium.europa.eu/prado/en/VAT-AO-01004/index.html)
   and the actual [2020 issuer sheet](https://epass.vatican.va/VATOrdinarypassport2020.pdf)
   record 1 October 2020. Its acquired page 1 was visually inspected. The shown
   number uses `PV` followed by zeroes, separately from the `PV` type field.
   The issuer summary bounds this generation to 17 December 2025. A specimen
   prefix does not qualify every ordinary allocation, even where it resembles
   the type code. The sheet and summary disagree on maximum validity
   (10 versus 5 years); no expiry or travel-status rule is inferred from either.

5. **2025 generation — independently investigated; SOURCED type-code change,
   incomplete numbering.** The actual
   [2025 issuer sheet](https://epass.vatican.va/VAT_Ordinary_passport_2025.pdf)
   names 18 December 2025 as first issue, replacing the 2020 model.
   [VAT-AO-01005](https://www.consilium.europa.eu/prado/en/VAT-AO-01005/index.html)
   independently corroborates the ordinary category and date. The actual
   issuer's [2025 brochure](https://epass.vatican.va/Brochure_2025_WEB_ORD_rev.pdf)
   was acquired, all four image-only pages rendered and visually read. Page 4
   states: “Starting 18 December 2025, the newly issued ordinary passports will
   have type code PP, instead of PV.” Its page 2 table explicitly labels these
   as passport **type** codes. This is not a rule that the passport **number**
   must start with PP, PV or KK. Page 3's numbering description concerns engraving
   and perforation of the same number, illustrated using a diplomatic
   document; it does not publish an ordinary allocation grammar.

The 2025 sheet's actual marked facsimile was visually read: `PP` is in the
   Type field, while `KK0000000` is in Passport No. The two fields are separate.
   The web entry's identical external reference is not independently promoted
   into a complete grammar. The issuer sheet again says 10 years while the
   general summary says 5; validity remains outside this number-only task.
   The cited issuer model is current for the stated period.

**Rejected candidates and open risks.**

`[A-Z]{2}[0-9]{7}`, `KK[0-9]{7}`, `PV[0-9]{7}` and `PP[0-9]{7}` are all
**unqualified**, not implemented. Repeated specimen shapes and receiver/MRZ
capacity do not exhaustively enumerate national numbers. Literal KK is not
proven compulsory; the 2020 specimen demonstrates why it cannot be inferred
from the 2013/2025 specimens. PP/PV type codes must not be imported as
number prefixes. No ICAO document-number control is converted into a national
checksum. Service/diplomatic numbering or image examples cannot source the
ordinary national rule.

**UNSOURCED remaining grammar:** exact permitted national-number lengths,
alphabets/mandatory positions, complete prefixes and significant-zero or
allocation boundaries across these generations remain unqualified by the
bounded official PRADO/issuer-website, brochure and legal search. This is an
acquisition/qualification conclusion, not a claim that no unpublished or
unlocated rule exists. No independent positive/negative validator vector set
or Faker anchors are manufactured for an absent qualified grammar.

No public personal existence oracle or issued-population reality test was
used; the personal-identifier risk remains open. No statement about issuance,
authenticity, assignment, uniqueness, identity, status, expiry or travel
eligibility follows. Existing TD3/MRZ processing, sensitive storage and masking
contracts are unchanged.

**Open questions**

**SOURCE_BLOCKED.** The issuer’s 2025 ordinary brochure identifies the change to PP in the type field. Its printed KK number differs from the 2020 PV example. The 2013 record also illustrates KK. The receiver’s general length range leaves the seven trailing positions unverified. The Holy See’s diplomatic and service books belong to separate issuing classes. [Vatican City 2025 ordinary booklet](https://epass.vatican.va/VAT_Ordinary_passport_2025.pdf) · [Issuer brochure](https://epass.vatican.va/Brochure_2025_WEB_ORD_rev.pdf) · [2020 specimen](https://epass.vatican.va/VATOrdinarypassport2020.pdf)

**Open evidence question.** Obtain an ordinary series-specific description for the printed KK or PV suffix. A change of document type alone supplies no serial grammar. Validation and native generation remain blocked.
