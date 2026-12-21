# Palestine, State of

[Reference index](README.md) · [Rule grades](../development/architecture.md#authority-and-scope) · [Postal areas, delivery points and historical passport numbers](../guide/address-relationships.md)

<a id="ps-postcode-provenance"></a>

## Palestinian postcode

`ps.postcode` · `Stdnum\PS\Postcode`

`ps.postcode` identifies the postcode administered by Palestine Post. Article 4 of the Minister’s Instructions No. 1 of 2022 specifies “حرف "P" وسبعة أرقام” for a property or facility and “حرف "P" وثلاثة أرقام” for an area. Article 4(3) expressly allows either as the postcode on an address. The Gazette published the instructions on 23 January 2022. Article 5 allocates area ranges from P100–P149 through P970–P999 without numerical gaps. [Official Gazette, issue 187, pp. 40–43](https://maqam.najah.edu/media/uploads/offizial_gazette/187_%D9%85%D8%B9_%D8%B4%D8%B9%D8%A7%D8%B1_compressed.pdf) · [Government legislation database, articles 4–5](https://mjr.ogb.gov.ps/Decrees/ViewText/32052)

**SOURCED.** A literal P precedes the three area digits 100–999. Four additional digits identify a final point of delivery. Both fields are contiguous. Accept ASCII lowercase p on input and restore uppercase. The UPU prints P6100154 for the postal administration and uses P126xxxx and P144xxxx to illustrate unknown delivery points. The legal area forms are P126 and P144. Literal x characters, national phone prefixes and box numbers are outside the field. Area ranges provide regional corroboration. The operator describes a staged rollout, initially covering northern population centres. Article 5 includes Gaza governorate ranges. Availability of a particular building code and current delivery coverage require separate evidence. [UPU, May 2025](https://www.upu.int/UPU/media/upu/PostalEntitiesFiles/addressingUnit/pseEn.pdf) · [Palestine Post, rollout and use](https://www.palpost.ps/home/reports/1254?culture=ar-SA)

**Generation.** Generate complete codes under the documented P610 area using one inclusive 0–9999 draw for the four-digit suffix. The shorter area form is accepted. No delivery point, allocation or recipient is asserted.
