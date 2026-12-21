# Mongolia

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Postal areas, delivery points and historical passport numbers](../guide/address-relationships.md)

<a id="mn-passport-qualification"></a>

## Mongolian ordinary passport number

**BLOCKED for validation and generation.** The ordinary electronic passport introduced in 2023 has an issuer-confirmed PE series. The character positions after PE, and the complete number of the earlier ordinary passport, remain unqualified.

**SOURCED for issuer, document and separate fields.** The Law on Civil State Registration, art. 17.2, distinguishes diplomatic, official and ordinary passports. Article 17.5.2 assigns ordinary passports to the state registration authority and diplomatic missions. The older consular issuance instruction, §§12(a), 13, records the passport series and number together in the passport-number field and distinguishes the registration entry, citizen register code and identity card. The ordinary application separately labels the issued or extended passport number and the registration number. None of these fields defines the number's length. [Registration law, arts. 4, 17](https://legalinfo.mn/mn/detail/13540), [historical consular instruction](https://legalinfo.mn/mn/detail?lawId=204000&showType=1), [Embassy declaration form, official-use section](https://mongolianembassy.us/wp-content/uploads/2025/06/ГАДААД-ПАСПОРТ-Мэдүүлгийн-маягт_1711748587.pdf).

**SOURCED for historical E series.** The State Registration Authority’s archive history identifies “Е” ordinary national foreign passports from 1992. Mongolia’s Ottawa embassy describes issuing this series on replacement of, among others, passports from before November 2002. This qualifies the series designation across a design change, without fixing the number of following digits. [Issuer archive history](https://burtgel.gov.mn/улсын-бүртгэлийн-архивын-үүсэл-хөгжил), [Ottawa consular instructions](https://ottawa.embassy.mn/index.php/subcategory/343).

**SOURCED for the electronic period and series.** Government Resolution 71/2023, annex §1.3, preserves passports issued before the design approved by Resolution 155/2022 took effect on 1 March 2023. Annex §1.5 distinguishes a machine-readable passport and one with a biometric chip. PRADO dates the 48-page electronic ordinary model to that day. It labels N16369 “External reference number” in the document description. Its recto numbering section supplies no positional instruction. Mongolia's presentation at the ICAO FAL Regional Forum names the issuer as the General Authority for State Registration and explicitly calls this the “Ordinary Passport (with PE series number)”. Slide 14 distinguishes the serial code from the ICAO emergency document type PE, and describes plans to change the ordinary code. The proposal establishes no PP serial range or implementation date. [Government resolution, §1.3](https://legalinfo.mn/mn/detail?lawId=16758884451661&showType=1), [EU examiner's record](https://www.consilium.europa.eu/prado/en/MNG-AO-01001/index.html), [Mongolia's presentation, slides 10 and 14](https://www.icao.int/sites/default/files/2025-07/1-TUGULDUR.pdf).

**UNSOURCED for complete formation.** The historical application and embassy cover illustration supply no readable numbered biodata specimen. The current state-registration law defines a separate civil registration number, which is also printed in the national passport. Neither that number, a diplomatic specimen, the production numbering feature, the PRADO reference nor the capacity of the MRZ supplies the alphabet and width following PE. The full-resolution PRADO biodata image was unavailable for independent examination. Treating every two-letter prefix as an ordinary series would admit unrelated documents. Fixing PE and an assumed seven decimals could reject other ordinary issues, including earlier books. No separator, significant-zero rule, national control, independently documented malformed ordinary specimen or constructive subset was established. No holder or issuance lookup was performed. Reopen with an applicable number specification or independently corroborated readable ordinary book series. [Embassy application and cover](https://mongolianembassy.us/passportorder/), [civil register definitions](https://legalinfo.mn/mn/detail/13540).

**Open questions**

**SOURCE_BLOCKED.** The issuing registration agency’s ICAO presentation identifies the ordinary electronic series PE. ID06’s Mongolia entry requests the personal ID and says the reference picture will be added. Neither gives the passport suffix. The two-letter/eight-digit civil registration field remains a different identifier. [Issuer presentation, slides 10 and 14](https://www.icao.int/sites/default/files/2025-07/1-TUGULDUR.pdf) · [ID06, p. 52](https://www.id06.se/wp-content/uploads/2022/06/Referenslista-av-Pass-och-Nationella-ID-som-kan-skannas-for-ID06-2.0-kort-ver.10.2.pdf#page=52)

Both JavaScript pins accept the cleaned field matching `[A-Z]{2}[0-9]{7}`. The unchanged specs exercise AB and EA positives with seven digits. Its cited PRADO URL points to diplomatic passports. PassportIndex and Wikipedia supply no ordinary PE suffix. No test identifies a class or issuing generation. [Implementation](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/mn/passport.ts) · [Tests](https://github.com/koblas/stdnum-js/blob/c9b0b954ba054297733b887f875b4fefd9f8b38b/src/mn/passport.spec.ts) · [Normalization, checksum and Python coverage](../development/research.md#comparing-implementations)

**Open evidence question.** Obtain the decimal or alphanumeric position rule for an identified PE or historical E issue. Validation and native generation remain blocked.

<a id="mn-postcode-provenance"></a>

## Mongolian postcode

`mn.postcode` · `Stdnum\MN\Postcode`

`mn.postcode` qualifies the Mongolian postcode field. Mongol Post defines “Бүсчлэлийн код /ZIP код/” as a five-digit sequence used in postal sorting. The regulator distinguishes a five-digit zoning code from the nine-digit “Шуудангийн нэгдсэн код” for a building. It specifies that four digits are appended to the zoning code. The UPU’s “Postcode” specifies five digits and its organizational address prints 15160-0065. Its ordinary and rural examples include 14560 and 21011. [Mongol Post FAQ, ZIP code](https://www.mongolpost.mn/mn/faq) · [Communications Regulatory Commission, unified postal code and addressing](https://crc.gov.mn/shuudan/suudangiin-negdsen-kod-xaiagzuulalt-2) · [UPU Mongolia](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/mngEn.pdf)

**SOURCED.** Five ASCII digits identify the routing zone. The nine-digit building form accepts contiguous digits or a single hyphen after the fifth, stores all nine digits, and prints that hyphen for postal presentation. Office numbers, box numbers and earlier postal indexes are outside this profile. The regulator describes building allocation through its geographic information system. The grammar does not imply complete building coverage or actual assignment.

**Generation.** One inclusive draw in 15000–15999 models a five-digit Ulaanbaatar zone. The nine-digit building form remains a parser branch. Generated zones have no assignment or delivery guarantee.
