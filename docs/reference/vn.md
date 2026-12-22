# Vietnam

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Tax, business and historical identifiers in Asia and Africa](../guide/asia-and-africa.md)

- [Vietnamese national postal code](#vn-postal-code-provenance)
- [Vietnamese ordinary passport numbers](#vn-passport-provenance)
- [Vietnamese taxpayer identification number (mã số thuế)](#vn-mst-provenance)

<a id="vn-postal-code-provenance"></a>

## Vietnamese national postal code

`vn.postal_code` · `Stdnum\VN\PostalCode`

The current national field `vn.postal_code` is **SOURCED**. Vietnam Post states “Mã bưu chính quốc gia bao gồm tập hợp 5 ký tự số” and dates application to 1 January 2018. The first position represents one of ten routing zones, including 0. The ministry illustrates its own code 10046. The UPU gives 11517 and 47816 for the same field. The five contiguous ASCII digits are canonical, including initial zeros. [Vietnam Post, national postcode](https://vnpost.vn/vi/hoat-dong-nganh/danh-sach-ma-buu-chinh-cac-tinh-thanh-moi-ra-nam-2018) · [Ministry, national postcode announcement](https://mst.gov.vn/cong-bo-ma-buu-chinh-quoc-gia-197137318.htm) · [UPU country sheet](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/vnmEn.pdf)

**Period and limits.** Decision 48/2008 refers to the historical “Mã bưu chính quốc gia 6 số”. Six-digit legacy values are outside the current selector. Decision 2334/QĐ-BKHCN revised commune, ward and equivalent assignments in 2025. No historical province table, address, or authority-specific route is inferred. The lexical Faker pads a single draw from 0–99999. Any unassigned five-digit result can pass. [Government, Decision 48/2008](https://vanban.chinhphu.vn/default.aspx?docid=75277&pageid=27160) · [Ministry, Decision 2334/QĐ-BKHCN](https://mst.gov.vn/van-ban-phap-luat/25175.htm)

<a id="vn-passport-provenance"></a>

## Vietnamese ordinary passport numbers

`vn.passport` · `Stdnum\VN\Passport`

**PARTIAL / FORMAT_ONLY, 24 November 2026.** `vn.passport` accepts the regular
non-chip P-series representation documented for the January 2023 design:
`P[0-9]{8}`. The nine ASCII bytes include any leading zeros. The
**LEXICAL_ONLY** Faker uses a fixed uppercase P and eight independent decimal
draws. It carries no generation or assignment inference.

**Issuing evidence and generation boundaries.**

- **2005 ordinary model.** PRADO lists VNM-AO-01002 from 1 October 2005. A
  contemporaneous legal practitioner's October 2010 answer describes one
  capital letter and seven digits for the ordinary field. A November 2024
  procurement-certificate guide also describes one letter and seven digits
  in its passport input, while IUX asks for eight characters in its Vietnam
  section. This is evidence of a shorter representation. The procurement
  form accepts applications for a professional certificate and does not
  identify the issuing series. The historical series, exact alphabet and
  independently supported construction remain open.
  [PRADO 01002](https://www.consilium.europa.eu/prado/en/VNM-AO-01002/index.html),
  [2010 answer](https://tuoitre.vn/so-ho-chieu-ghi-o-dau-407836.htm),
  [government receiving guide, p. 23](https://chungchidauthau.mof.gov.vn/files/tb/7f8446c34de5c1cd76c962e3964679a949e0c5cc72b269e4bb850226b6c75f96/Phu%CC%A3%20lu%CC%A3c%20%C4%91i%CC%81nh%20ke%CC%80m%20Tho%CC%82ng%20ba%CC%81o%20nga%CC%80y%2015.11.2024%20-%20TTHT%C4%90T.pdf),
  [IUX receiving requirements](https://help.iux.za.com/hc/en-us/articles/15166381211279-proof-of-identity-poi-documents-for-iux).
- **July 2022.** The Ministry of Public Security (MPS) introduced the new
  ordinary non-chip book on 1 July. The government identifies the number
  series of the new ordinary book as “có số serial bắt đầu bằng ký tự "P"”.
  The Danish National ID Centre (NIDC) interviewed MPS in April 2023. MPS
  called both the July and January non-chip designs P-series, while NIDC's
  July specimen actually shows an A-series number. The library cannot
  identify a July document from its prefix and does not require that every
  July passport carry P.
  [MPS announcement](https://www.bocongan.gov.vn/bai-viet/tu-ngay-0172022-bo-cong-an-bat-dau-cap-ho-chieu-pho-thong-mau-moi-d2-t32146),
  [government notice, 29 July 2022](https://xaydungchinhsach.chinhphu.vn/vi-sao-duc-tam-thoi-chua-cong-nhan-mau-ho-chieu-moi-cua-viet-nam-11922072807205744.htm),
  [PRADO 01001](https://www.consilium.europa.eu/prado/en/VNM-AO-01001/index.html),
  [NIDC, 29 February 2024, pp. 3–5](https://fln.dk/media/mropbi3r/viet162.pdf).
- **January 2023 and the biometric rollout.** NIDC's January non-chip
  specimen, p. 3 image 7, labels the printed field “Số Hộ chiếu / Passport
  No.” and shows `P00000000`. The type P and the personal ID field occupy
  separate labelled positions. Its MRZ repeats the nine characters followed
  by a separate control. In a photographic comparison published on 16 April
  2024, Huỳnh Phương expressly describes the new ordinary non-chip passport
  number as “số hộ chiếu bắt đầu bằng chữ P và 8 chữ số”. Repeated versions
  of the comparison count as one source. Separately, PRADO dates the
  electronic 03001 model to 1 January 2023. MPS dates citizen issuance of
  ordinary chip passports to 1 March. NIDC calls them E-series and describes
  overseas applications separately under Q-series. Their exact constructions
  are outside this decision. [NIDC, pp. 3–5](https://fln.dk/media/mropbi3r/viet162.pdf),
  [published comparison](https://kenh14.vn/ho-chieu-gan-chip-co-gi-khac-ho-chieu-thuong-xin-xo-ra-sao-ma-ai-cung-nen-lam-moi-20240416010238339.chn),
  [PRADO 03001](https://www.consilium.europa.eu/prado/en/VNM-AO-03001/index.html),
  [MPS rollout](https://bocongan.gov.vn/bai-viet/trien-khai-cap-ho-chieu-pho-thong-co-gan-chip-dien-tu-cho-cong-dan-viet-nam-tu-ngay-0132023-d2-t34397).
- **Legal position through November 2026.** Circular 31/2023, art. 2(1)(h)
  requires the perforated letters and numbers to match those on page one.
  Art. 2(2)(c) names the ordinary model HCPT. HCPT-RG is the abbreviated
  procedure and the other models are official or diplomatic. These codes
  describe document classes. Circular 68/2025 changes scope, blank-document
  production and management, and border travel-document forms. Circular
  69/2026 art. 1 replaces application, reporting and related forms with
  effect from 1 July 2026. Neither amendment specifies a new character rule
  for the passport number. [31/2023, art. 2](https://congbaocdn.chinhphu.vn/CongBaoCP/VanBan/2023/7/39952/46135-1-2023929-93031-2023-tt-bca.pdf),
  [68/2025](https://congbaocdn.chinhphu.vn/CongBaoCP/VanBan/2025/7/45889/58313-1-20251117-111868-2025-tt-bca.pdf),
  [69/2026](https://bocongan.gov.vn/media/bca-media/library-20260605162947-b5b3b663-47e8-48b9-8dbc-431d44435183-thong-tu-69-2026-tt-bca-hc-gth.pdf).

**Grades, construction and costs.**

- **Literal P.** SOURCED for the named ordinary series. The government identifies the prefix and the NIDC specimen shows uppercase ASCII P in the number field.

- **Eight ASCII decimal positions and significant zeros.** CORROBORATED for the non-chip P family. The direct comparison gives the length and positions. The NIDC specimen confirms the same printed field with eight zero digits. The shorter receiving rule cannot be applied to this version.

- **Fixed P and eight decimal draws.** CORROBORATED lexical construction, independently supported by the comparison and NIDC's specimen. Seed 42 produces `P64861526`.

- **Complete series allocation, numeric bounds, national checksum, historical and other current classes.** UNSOURCED as rejecting rules. Document type, application reference, personal ID and TD3 check digit do not supply a national control.

This domain contains 100,000,000 lexical strings. Unallocated serials and
identifiers from other schemes can match. Other genuine Vietnamese passports,
including shorter historical forms, can fail. No personal issued-population
existence oracle was used, so rejection risk remains open. Parsing and
generation establish no assignment, nonassignment, authenticity, uniqueness,
identity, current status, expiry or travel eligibility.

<a id="vn-mst-provenance"></a>

## Vietnamese taxpayer identification number (mã số thuế)

**Related fields.** [Circular 90/2026, article 5](../guide/asia-and-africa.md#business-records-and-fixtures) distinguishes a ten-digit base and a three-digit extension. Keep suffixes 001–999 to reconstruct the extended form. A twelve-digit personal record has neither conversion.

**Tax assignment fields.** Circular 90/2026, article 5, pp. 5–6, names “Cấu trúc mã số thuế” and defines the first two positions as “số phân khoảng của mã số thuế”. `allocationRangeCode(): ?string` reads that range on the ten- and thirteen-digit layouts. `serialNumber(): ?string` returns the next seven digits, retaining zeros. `checkDigit(): ?string` returns N10 as supplied, without arithmetic verification. `suffix(): ?string` reads the three-digit ordinal only when present. Its presence alone cannot establish a branch relationship. The historical groupings below preserve the same positions. All four return null for the twelve-digit personal number. These getters do not convert the number or infer demographic details. To extract the base from a thirteen-digit MST, use `toTenDigitBase()`. Keep the suffix so you can restore it with `withSuffix()` on the ten-digit base.

`vn.mst` · `Stdnum\VN\Mst`

**PARTIAL, historical-profile Faker.** `vn.mst` represents the tax identifier in registration with the Vietnamese tax administration. Tax Administration Law 108/2025/QH15, art. 11, names “Mã số thuế”. Its first two paragraphs equate it for specified holders with their personal identity number or their enterprise, cooperative or dependent-unit registration code. Other taxpayers receive a tax-administration number. The primary facet is Tax, with Person and Company facets for those statutory identities. Width or a syntactic match cannot determine the holder, issuing pathway or linkage. [Law 108/2025/QH15, art. 11](https://vanban.chinhphu.vn/?classid=1&docid=216541&pageid=27160&typegroupid=3).

- **Tax-issued representation.** **SOURCED.** Ministry of Finance Circular 90/2026/TT-BTC, art. 5, specifies the tax-authority-issued structure. N1–2 select an allocation range. N3–9 range from 0000001 to 9999999. “Chữ số N₁₀ là chữ số kiểm tra” designates the control. A 13-digit number appends N11–13 in 001–999. Article 5 specifies the hyphen between the ten- and three-digit fields. The ten-digit form covers independent units, certain individuals and other statutory cases. The thirteen-digit form covers dependent units and other cases including designated withholding arrangements. Some large multi-level systems retain their ten-digit provincial unit codes. Accept compact or exact 10-3, preserve zeros and reject zero serials for these two lengths. The exhaustive allocation ranges are **UNSOURCED** (`vn-mst-allocation`). Unassigned prefixes can pass. No province whitelist or assertion about the holder follows. [Circular 90/2026, art. 5(1)–(2), pp. 5–7](https://datafiles.chinhphu.vn/cpp/files/vbpq/2026/7/90-btc.signed.pdf).

- **Earlier forms.** **SOURCED.** Circular 79/1998/TT-BTC, §II.1–2, displays 2-7-1 and 2-7-1-3 groups with the same numeric limits. Accept these exact hyphenated spellings too. Its VAT calculation-method indicator printed alongside a code was a separate field and has no place in the canonical string. Circular 85/2007 explicitly preserved identifiers issued under the 1998, 2003, 2004 and 2006 instruments. Circular 95/2016 also confirms the serials and control positions. No reconstruction of pre-1998 schemes. [Circular 79/1998, §II](https://vbpl.moj.gov.vn/botaichinh/Pages/vbpqen-toanvan.aspx?ItemID=1482&dvid=281), [Circular 85/2007, §IV](https://vanban.chinhphu.vn/default.aspx?docid=32618&pageid=27160), [Circular 95/2016, art. 5](https://datafiles.chinhphu.vn/cpp/files/vbpq/2016/09/95-btc.signed.pdf).

- **Personal identity used for tax.** **SOURCED.** From 1 July 2025 the 12-digit personal identity number of the eligible individual or household representative is used in tax transactions subject to the required database match. Pre-transition documents can still show the older code. Circular 86/2024 took effect 6 February 2025. From 1 July 2026 Law 108 and Circular 90 apply. Article 5(2)(a) of the latter retains ten-digit tax-issued numbers for foreign nationals and Vietnamese nationals abroad without a national database PIN. Accept a compact 12-digit ASCII string without imposing tax-issued serial, suffix or control rules. Invalid or unlinked personal numbers can pass. No national-ID allocation or identity certification is implied. [Circular 86/2024, arts. 5, 38](https://datafiles.chinhphu.vn/cpp/files/vbpq/2025/01/86-btc.pdf), [State Audit Office transition guidance](https://sav.gov.vn/vi/page/dangbokiemtoannhanuoc/bai-viet/tu-1-7-2025-su-dung-so-dinh-danh-ca-nhan-thay-cho-ma-so-thue-2025-06-27-11-42-58), [Circular 90/2026](https://vanban.chinhphu.vn/?classid=1&docid=218839&pageid=27160&typegroupid=6).

- **N10 arithmetic.** **SOURCED for the 1998 profile; UNSOURCED** across all issuance periods (`vn-mst-control`). Circular 79/1998, Annex 1, weights positions 1–9 by 31, 29, 23, 19, 17, 13, 7, 5, 3. With sum modulo 11 equal to zero, skip that serial. Otherwise N10 equals ten minus the remainder. The ministry's hypothetical candidate has sum 158, remainder 4 and control 6. The justice database gives the instrument's repeal date as 18 August 2003. Later Circulars 95, 86 and 90 identify N10 without qualifying those weights for all contemporary codes. A string alone carries no issue date. The validator admits a mistyped control or an unallocated body instead of rejecting on the repealed rule. [Ministry circular and worked Annex 1](https://vbpl.moj.gov.vn/botaichinh/Pages/vbpq-print.aspx?ItemID=7609&dvid=281), [Justice Ministry legislative history](https://vbpl.moj.gov.vn/bogiaothong/Pages/vbpq-toanvan.aspx?ItemID=7609).

**Generation.** The Faker models only the historical independent-unit 10-digit structure. It uses prefix 01 from the ministry example. One seeded inclusive draw 1–999999 fills the first six serial digits, padded on the left. Try final serial digit 0 and advance it to 1 when the initial residue is zero. This increases the sum by 3, so the second candidate always has nonzero remainder. Append the historical N10. No dependent-unit, modern personal, registry, safe nonassignment or current tax-status guarantee. The clock does not enter this construction.

The worked Annex 1 candidate, synthetic boundaries and deliberately malformed derivatives are independent of the PHP validator and external comparators. No taxpayer register was queried. Absence of an issuance check leaves administrative exceptions, incomplete pre-1998 history, prefix allocation and matching of personal records open. String conversion and JSON return canonical text. Select the masked format for display.
