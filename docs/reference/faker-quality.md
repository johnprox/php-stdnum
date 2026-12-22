# Generation domains by identifier

Look up a selector to see exactly what its native `fake()` method constructs. A fixture can pass local validation and still fail an unpublished issuer rule, or coincide with a real identifier. Use it for offline application tests. Issuance, registration, holder identity, uniqueness and nonassignment require separate evidence. [Native generation and clock options](../guide/generation.md) · [Jump to the selector table](#registered-generation-domains)

| Construction level | Guarantee |
| --- | --- |
| `LEXICAL_ONLY` | Produces the stated grammar and library input form. Other issuer formation rules may be unknown. |
| `SOURCE_CONSTRAINED` | The generated subset incorporates at least one source-backed component, range or formation rule. |
| `CONTROL_CONSTRAINED` | Satisfies the stated control calculation within the generated subset. The equation's source grade and applicable period are recorded separately. |
| `DELEGATED` | Uses the selected national generator's profile. EU VAT defaults to Germany. |

Profiles can combine levels. Control coverage can also depend on a branch. For example, Czech and Slovak historical nine-digit personal numbers have no checksum, while ten-digit generated numbers include a control. EU VAT delegates to the national profile, including the checksum-free modern Latvian form. Slovak VAT parsing is syntax-only, and Romanian NIF parsing accepts a wider domain than its generator.

The evidence grade belongs to the underlying rule. The Canadian SIN and Australian TFN equations and the universal applicability of the Swiss UID equation are CORROBORATED. A library-selected range shapes fixtures without implying that an issuer reserved the range for tests. See each row's source for applicable periods, uncertainty and generation restrictions. [Source grades](../development/research.md#evidence-grades) · [Validation limits](limitations.md)

## Registered generation domains

<!-- BEGIN GENERATED: faker quality (composer generate-faker-quality) -->

606 registered identifiers: **594 Fakers**, **12 validator-only**. Levels describe construction; rule grades remain separate.

| Stable ID | Construction levels | Control scope | Subset / missing capability | Evidence |
|---|---|---|---|---|
| `ad.codi_postal` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 1 through 7, rendered with AD%d00. | [Source](ad.md#ad-codi-postal-provenance) |
| `ad.nrt` | SOURCE_CONSTRAINED | UNKNOWN | A-class Andorran public limited company, six-digit body in 700000–799999 and an opaque uppercase control letter. | [Source](ad.md#ad-nrt-provenance) |
| `ad.passport` | LEXICAL_ONLY | NONE | Fixed PP plus seven ordered decimal draws. | [Source](ad.md#ad-passport-provenance) |
| `ae.emirates_id` | SOURCE_CONSTRAINED | UNKNOWN | Emirates ID structural profile with country 784, illustrated year field 1945, seven decimal positions and an opaque closing digit. | [Source](ae.md#ae-emirates-id-provenance) |
| `ae.trn` | SOURCE_CONSTRAINED | NONE | One unchanged seller or buyer TRN from the Ministry of Finance sample invoice. | [Source](ae.md#ae-trn-provenance) |
| `af.passport` | LEXICAL_ONLY | NONE | Historical O-series ordinary visual field, O followed by seven decimal positions. | [Source](af.md#af-passport-provenance) |
| `af.postcode` | LEXICAL_ONLY | NONE | Three independent inclusive draws, province 10–43, city or district 01–99 and delivery zone 01–99, formatted as three two-digit fields. | [Source](af.md#af-postcode-provenance) |
| `af.tin` | LEXICAL_ONLY | UNKNOWN | Inclusive 0–99,999 padded to 5 digits, then inclusive 0–99,999 padded to 5 digits. This samples the published ten-place taxpayer field. The registration guide gives no applicable issuer control or sequence. | [Source](af.md#af-tin-provenance) |
| `ag.passport` | LEXICAL_ONLY | UNKNOWN | Fixed A and 6 independent decimal draws. | [Source](ag.md#ag-passport-provenance) |
| `ai.postcode` | LEXICAL_ONLY | NONE | Always AI2640. | [Source](ai.md#ai-postcode-provenance) |
| `ai.tin` | SOURCE_CONSTRAINED | UNKNOWN | Non-individual Anguillan TIN with initial 2 and nine further decimal positions. | [Source](ai.md#ai-tin-provenance) |
| `al.kodi_postar` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 1001 through 1010, rendered with %04d. | [Source](al.md#al-kodi-postar-provenance) |
| `al.nipt` | SOURCE_CONSTRAINED | UNKNOWN | January 1, 2001 Tirana business registration layout K11301, an order in 001–009, and an opaque uppercase check letter. | [Source](al.md#al-nipt-provenance) |
| `al.passport` | LEXICAL_ONLY | NONE | Fixed AA plus 7 ordered decimal draws; lexical construction only. | [Source](al.md#al-passport-provenance) |
| `am.passport` | LEXICAL_ONLY | NONE | Fixed historical AA plus one integer draw in 200001..700000, padded to seven decimal positions. | [Source](am.md#am-passport-provenance) |
| `am.postcode` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 1 through 99, rendered with %04d. | [Source](am.md#am-postcode-provenance) |
| `am.tin` | LEXICAL_ONLY | UNKNOWN | Seven decimal Armenian tax serial positions followed by an opaque eighth digit. | [Source](am.md#am-tin-provenance) |
| `ao.bi` | SOURCE_CONSTRAINED | UNKNOWN | Angolan BI with nine decimal sequence positions, two uppercase letters, two decimal version positions and one opaque control digit. | [Source](ao.md#ao-bi-provenance) |
| `ao.nif` | SOURCE_CONSTRAINED | UNKNOWN | Fixed 5, then inclusive 0–9,999 padded to 4 digits, then inclusive 0–99,999 padded to 5 digits. This samples the 2019 AGT type-5 corporate spelling. Current foreign-person sequences, citizen BI numbers and the former type-7 field have separate histories. | [Source](ao.md#ao-nif-provenance) |
| `ao.passport` | LEXICAL_ONLY | UNKNOWN | N + seven decimal draws | [Source](ao.md#ao-passport-provenance) |
| `ar.cbu` | CONTROL_CONSTRAINED | ALL | Choose an institution code from 001 to 999, draw four branch digits and thirteen account digits, then calculate each block’s check digit independently. No allocation directory is consulted. | [Source](ar.md#ar-cbu-provenance) |
| `ar.cpa` | SOURCE_CONSTRAINED | NONE | Draw province index 0..23 in ABCDEFGHJKLMNPQRSTUVWXYZ, locality 1000..9999, then three independent 0..25 draws for A..Z. | [Source](ar.md#ar-cpa-provenance) |
| `ar.cuit` | SOURCE_CONSTRAINED | UNKNOWN | Argentine legal-person CUIT with prefix 30, eight entity positions and an opaque verification digit. | [Source](ar.md#ar-cuit-provenance) |
| `ar.cvu` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Draw four PSP digits and twelve customer digits. Use the fixed 000 marker and the reserved 0, then calculate each BCRA block’s check digit independently. The components cannot establish allocation or nonassignment. | [Source](ar.md#ar-cvu-provenance) |
| `ar.dni` | SOURCE_CONSTRAINED | UNKNOWN | Use the modern RENAPER 70-million series. Fix 70 and append six padded digits for domestic field tests. The 60-million fiscal block, historical F/M and other registration routes are outside this subset. | [Source](ar.md#ar-dni-provenance) |
| `ar.passport` | LEXICAL_ONLY | NONE | Fixed AAL followed by six decimal draws. | [Source](ar.md#ar-passport-provenance) |
| `at.businessid` | CONTROL_CONSTRAINED | ALL | An unpadded decimal serial from 1 through 999999 and its lowercase BMF MOD17 check letter. | [Source](at.md#at-businessid-provenance) |
| `at.passport` | LEXICAL_ONLY | NONE | Fixed AP plus seven ordered decimal draws. | [Source](at.md#at-passport-provenance) |
| `at.postleitzahl` | LEXICAL_ONLY | NONE | One draw 1000–9999. | [Source](at.md#at-postleitzahl-provenance) |
| `at.tin` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Office 93 from the worked example, a zero-padded six-digit serial from 000000 through 899999, and its Luhn control. | [Source](at.md#at-tin-provenance) |
| `at.vat` | CONTROL_CONSTRAINED | ALL | U + seven decimal body digits + Austrian offset-Luhn control. | [Source](at.md#at-vat-provenance) |
| `at.vnr` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Serial 100..999, control at position 4, DDMMYY projected from complete date 1800..2099. | [Source](at.md#at-vnr-provenance) |
| `au.abn` | CONTROL_CONSTRAINED | ALL | Nine-digit body residue 11..88; unique decimal leading pair 99-residue. | [Source](au.md#au-abn-provenance) |
| `au.acn` | CONTROL_CONSTRAINED | ALL | Eight drawn body digits including leading zeros and ASIC control. | [Source](au.md#au-acn-provenance) |
| `au.arbn` | CONTROL_CONSTRAINED | ALL | Eight drawn body digits including leading zeros and ASIC control. | [Source](au.md#au-arbn-provenance) |
| `au.bsb` | LEXICAL_ONLY | UNKNOWN | One draw from 0 through 999999, rendered as six digits. | [Source](au.md#au-bsb-provenance) |
| `au.passport` | LEXICAL_ONLY | NONE | Issuer-illustrated PA prefix followed by seven independent decimal draws only. No inferred allocation of other prefixes. | [Source](au.md#au-passport-provenance) |
| `au.postcode` | LEXICAL_ONLY | NONE | One zero-padded four-digit draw. | [Source](au.md#au-postcode-provenance) |
| `au.tfn` | CONTROL_CONSTRAINED | ALL | Nine digits: body 10000000..99999999; at most one cyclic final-body adjustment for unusable control 10. | [Source](au.md#au-tfn-provenance) |
| `aw.persoonsnummer` | LEXICAL_ONLY | UNKNOWN | Inclusive 0–9,999,999 padded to 7 digits. This samples the seven-place taxpayer spelling in the payment guide. A leading zero is significant. The eight-place form and extra payment-reference digit are separate. | [Source](aw.md#aw-persoonsnummer-provenance) |
| `az.fin` | LEXICAL_ONLY | UNKNOWN | Generate seven independent characters in left-to-right order from 0123456789ABCDEFGHJKLMNPQRSTUVWXYZ under the Economy Ministry FİN instructions. An initial zero is significant. The detached eighth card character stays outside the field. | [Source](az.md#az-fin-provenance) |
| `az.passport` | LEXICAL_ONLY | NONE | Fixed C plus eight ordered decimal draws. | [Source](az.md#az-passport-provenance) |
| `az.postcode` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 1000 through 1099, rendered with AZ%04d. | [Source](az.md#az-postcode-provenance) |
| `az.voen` | LEXICAL_ONLY | UNKNOWN | One draw 1–999999999, padded to nine decimals for the resolution 222 historical VÖEN. | [Source](az.md#az-voen-provenance) |
| `ba.jib` | SOURCE_CONSTRAINED | UNKNOWN | FBiH resident legal-person headquarters PJIB with 42, observed canton field 00, four internal digits, an opaque control, 000 headquarters and another opaque control. | [Source](ba.md#ba-jib-provenance) |
| `ba.jmbg` | SOURCE_CONSTRAINED | UNKNOWN | Domestic Bosnian JMB for a February 2016 birth, region 11, lower 000–499 sequence partition and opaque terminal control. | [Source](ba.md#ba-jmbg-provenance) |
| `ba.passport` | LEXICAL_ONLY | NONE | Fixed W plus 7 ordered decimal draws; lexical construction only. | [Source](ba.md#ba-passport-provenance) |
| `ba.postanski_broj` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 71120 through 71125, rendered with %05d. | [Source](ba.md#ba-postanski-broj-provenance) |
| `ba.vat` | SOURCE_CONSTRAINED | UNKNOWN | Project the last twelve digits from a single synthetic Federation JIB. | [Source](ba.md#ba-vat-provenance) |
| `bb.postal_code` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 26000 through 26099, rendered with BB%05d. | [Source](bb.md#bb-postal-code-provenance) |
| `bb.tin` | LEXICAL_ONLY | UNKNOWN | Fixed 1, then inclusive 0–999,999 padded to 6 digits, then inclusive 0–999,999 padded to 6 digits. This samples the post-June-2018 TAMIS TIN beginning with 1. The registration reference and individual National Registration Number have separate forms. | [Source](bb.md#bb-tin-provenance) |
| `bd.nid` | SOURCE_CONSTRAINED | UNKNOWN | Ten-digit Bangladesh smart-card NID with nine variable positions and one opaque terminal control. | [Source](bd.md#bd-nid-provenance) |
| `bd.postcode` | LEXICAL_ONLY | NONE | One inclusive nextInt(0, 9999) draw, zero-padded to 4 digits. | [Source](bd.md#bd-postcode-provenance) |
| `be.bis` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Use a complete date in 1900–2099 up to the reference day. Add 40 to the month for known sex. Choose an odd counter from 001 to 999 for males or an even counter from 000 to 998 for females. Apply the century-specific mod 97 complement. | [Source](be.md#be-bis-provenance) |
| `be.eid` | SOURCE_CONSTRAINED | UNKNOWN | Belgian citizen fingerprint-model card serial, initial 595, seven variable digits and two opaque decimal controls. | [Source](be.md#be-eid-provenance) |
| `be.ogm_vcs` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Ten 0..9 digit draws including leading zeros; modulo 97 control with zero represented 97. | [Source](be.md#be-ogm-vcs-provenance) |
| `be.passport` | LEXICAL_ONLY | NONE | Two A-Z draws then six decimal draws, choosing the independently documented historical six-digit subset. | [Source](be.md#be-passport-provenance) |
| `be.postcode` | LEXICAL_ONLY | NONE | One zero-padded four-digit draw. | [Source](be.md#be-postcode-provenance) |
| `be.rrn` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Use a complete date in 1900–2099 up to the reference day. Choose an odd counter from 001 to 997 for males or an even counter from 002 to 998 for females. Apply the century-specific mod 97 complement. | [Source](be.md#be-rrn-provenance) |
| `be.vat` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Leading 0/1, seven further body digits, then literal control 01..97. | [Source](be.md#be-vat-provenance) |
| `bf.code_postal` | LEXICAL_ONLY | NONE | Five digits in the 100 prefix illustrated at Ouagadougou. | [Source](bf.md#bf-code-postal-provenance) |
| `bg.egn` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Complete date 1800..2099; century month offsets; sex-parity serial 000..999. | [Source](bg.md#bg-egn-provenance) |
| `bg.passport` | LEXICAL_ONLY | NONE | Nine ordered decimal draws in the historical lexical envelope. | [Source](bg.md#bg-passport-provenance) |
| `bg.pnf` | CONTROL_CONSTRAINED | ALL | Nine decimal body positions including leading zeros and the final digit used in the 2014 NSI reporting field. | [Source](bg.md#bg-pnf-provenance) |
| `bg.postcode` | SOURCE_CONSTRAINED | NONE | One inclusive draw 1000–9999. | [Source](bg.md#bg-postcode-provenance) |
| `bg.vat` | CONTROL_CONSTRAINED | ALL | Nine-digit EIK only: eight drawn digits and EIK control. | [Source](bg.md#bg-vat-provenance) |
| `bh.postcode` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 100 through 1299, rendered with %d. | [Source](bh.md#bh-postcode-provenance) |
| `bh.vat` | LEXICAL_ONLY | UNKNOWN | Fixed 20, then inclusive 0–9,999,999 padded to 7 digits, then inclusive 0–999,999 padded to 6 digits. This samples the full certificate field in the witnessed 20 series. The ten-digit VAN, other series and taxpayer/group status fall outside the fixture. | [Source](bh.md#bh-vat-provenance) |
| `bm.postal_code` | LEXICAL_ONLY | NONE | One inclusive draw from 0 through 99 formatted as `FL%02d`. | [Source](bm.md#bm-postal-code-provenance) |
| `bn.poskod` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 0 through 99, rendered with BR%02d26. | [Source](bn.md#bn-poskod-provenance) |
| `bo.ci` | LEXICAL_ONLY | UNKNOWN | Draw a six-digit positive root from 100000 through 999999 for the SIGEP CI field. The optional duplicate complement and issuing-department extension are separate fields. | [Source](bo.md#bo-ci-provenance) |
| `br.cep` | LEXICAL_ONLY | NONE | One eight-position zero-padded draw from 1000000–99999999. | [Source](br.md#br-cep-provenance) |
| `br.cnpj` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | By default, draw twelve digits. If all are zero, set the last to 1. The alphanumeric option draws one letter from A–Z followed by eleven base 36 characters. Both forms append the official check digits. | [Source](br.md#br-cnpj-provenance) |
| `br.cpf` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Two bounded draws select eight prefix digits and a ninth digit excluding the identical-body sequence; append two CPF controls. No demographic or allocation constraints. | [Source](br.md#br-cpf-provenance) |
| `br.nis` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | CONDITIONAL | Ten-digit PIS bodies in the 1060000000–1069999999 series with the CAIXA check digit. | [Source](br.md#br-nis-provenance) |
| `br.passport` | LEXICAL_ONLY | NONE | Two A-Z letter draws followed by six decimal draws; lexical sampling without a series-allocation filter. | [Source](br.md#br-passport-provenance) |
| `bs.passport` | LEXICAL_ONLY | UNKNOWN | Fixed ER and seven decimal draws. | [Source](bs.md#bs-passport-provenance) |
| `bt.postal_code` | LEXICAL_ONLY | NONE | One inclusive draw from 11000 through 11099 formatted as `%05d`. | [Source](bt.md#bt-postal-code-provenance) |
| `by.passport` | LEXICAL_ONLY | NONE | Chosen fixed AA plus seven ordered decimal draws; no allocated-series claim. | [Source](by.md#by-passport-provenance) |
| `by.postcode` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 220000 through 220099, rendered with %06d. | [Source](by.md#by-postcode-provenance) |
| `by.unp` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Historical Minsk city numeric eight-position body 10000000–18999999 followed by its decimal control. For residue ten move the units by one within the same ten-serial block. | [Source](by.md#by-unp-provenance) |
| `bz.passport` | LEXICAL_ONLY | UNKNOWN | Fixed P and 7 independent decimal draws. | [Source](bz.md#bz-passport-provenance) |
| `bz.tin` | LEXICAL_ONLY | NONE | Inclusive 0–999,999 padded to 6 digits. This samples the visible six-digit SIGTAS field with leading zeros. Tax-class extensions and the seventh internal check stay outside the public value. | [Source](bz.md#bz-tin-provenance) |
| `ca.bc_phn` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | PCR prefix 9 and seven padded decimal positions. Use a final body digit of zero unless its residue is 0 or 1, when one makes the check representable. Append the one-digit PCR control. | [Source](ca.md#ca-bc-phn-provenance) |
| `ca.bc_pst` | LEXICAL_ONLY | UNKNOWN | PST followed by one draw from 0 through 99999999 padded to eight digits. The current B.C. PST field dates from 2013. | [Source](ca.md#ca-bc-pst-provenance) |
| `ca.business_number` | LEXICAL_ONLY | UNKNOWN | Inclusive 1..999999999 rendered as exactly nine ASCII digits. All-zero placeholder excluded by library sampling policy. | [Source](ca.md#ca-business-number-provenance) |
| `ca.gst_hst` | LEXICAL_ONLY | UNKNOWN | Exactly one BusinessNumber Faker call with identical seed/now, followed by fixed RT0001. | [Source](ca.md#ca-gst-hst-provenance) |
| `ca.itn` | LEXICAL_ONLY | UNKNOWN | 08 or 09 chosen with one draw, then inclusive 0..9999999 rendered as seven ASCII digits. | [Source](ca.md#ca-itn-provenance) |
| `ca.passport` | LEXICAL_ONLY | NONE | Current LddddddLL structure only; one A-Z draw, six decimal draws, then two A-Z draws. | [Source](ca.md#ca-passport-provenance) |
| `ca.postal_code` | LEXICAL_ONLY | NONE | Six ordered letter/digit draws with the first-position alphabet. | [Source](ca.md#ca-postal-code-provenance) |
| `ca.qst` | LEXICAL_ONLY | UNKNOWN | General-system ten-digit field formed from two five-digit decimal draws, followed by TQ0001 as in the Revenu Québec taxi illustration. | [Source](ca.md#ca-qst-provenance) |
| `ca.sin` | CONTROL_CONSTRAINED | ALL | Initial digit 1..7, seven drawn body digits, then forward Luhn control. | [Source](ca.md#ca-sin-provenance) |
| `ca.trust_account_number` | LEXICAL_ONLY | UNKNOWN | T + inclusive 1..99999999 rendered as eight ASCII digits. T00000000 excluded by library sampling policy. | [Source](ca.md#ca-trust-account-number-provenance) |
| `ca.ttn` | LEXICAL_ONLY | UNKNOWN | 01 or 03 chosen with one draw, then inclusive 0..9999999 rendered as seven ASCII digits. | [Source](ca.md#ca-ttn-provenance) |
| `cd.code_postal` | LEXICAL_ONLY | NONE | One inclusive draw from 1 through 99 formatted as `1003%02d1`. | [Source](cd.md#cd-code-postal-provenance) |
| `ch.ahv` | — | NONE | The scope of BSV WL VA/IK Rz 1203 on forming your own numbers remains unresolved, including access to the approved test catalogue and purely local generation. ZAS assignment, 24 test numbers in the original format and separate reserved test identifiers in 900–999 do not authorize arbitrary numbers starting with 756. | [Source](ch.md#ch-ahv-provenance) |
| `ch.passport` | LEXICAL_ONLY | NONE | Fixed X plus seven ordered decimal draws; deliberate synthetic subset, no historical-series assertion. | [Source](ch.md#ch-passport-provenance) |
| `ch.plz` | LEXICAL_ONLY | NONE | One draw 1000–9999. | [Source](ch.md#ch-plz-provenance) |
| `ch.qr_reference` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Draw 26 digits from 0 to 9. If all are zero, set the last to 1 without another draw. Append the Annex B check digit. | [Source](ch.md#ch-qr-reference-provenance) |
| `ch.uid` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | CHE + nonzero-leading eight-digit body selected from finite candidates with decimal modulo 11 control. | [Source](ch.md#ch-uid-provenance) |
| `ch.vat` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Exactly one UID Faker call with identical seed/now; append canonical MWST. | [Source](ch.md#ch-vat-provenance) |
| `ci.passport` | LEXICAL_ONLY | UNKNOWN | Fixed 58CI and five decimal draws. | [Source](ci.md#ci-passport-provenance) |
| `ck.rmd` | LEXICAL_ONLY | UNKNOWN | Generate all five ASCII positions of the Collector’s RMD return field, retaining leading zeros. The 100,000 possible spellings can readily collide with registered taxpayers. Allocation and any issuer control remain open. | [Source](ck.md#ck-rmd-provenance) |
| `cl.codigo_postal` | LEXICAL_ONLY | NONE | One integer 1000000..9999999, padded to seven. | [Source](cl.md#cl-codigo-postal-provenance) |
| `cl.passport` | LEXICAL_ONLY | NONE | Fixed P followed by eight decimal draws in the pre-redesign family. | [Source](cl.md#cl-passport-provenance) |
| `cl.rut` | CONTROL_CONSTRAINED | ALL | Positive eight-digit body 10000000–19999999 followed by its decimal or K control. This interval omits the documented SII reporting sentinels. | [Source](cl.md#cl-rut-provenance) |
| `cn.passport` | LEXICAL_ONLY | NONE | Latest E plus one local allowed-letter draw and seven decimal draws. | [Source](cn.md#cn-passport-provenance) |
| `cn.postal_code` | LEXICAL_ONLY | NONE | One inclusive integer 0..999999, left padded to 6 digits | [Source](cn.md#cn-postal-code-provenance) |
| `cn.ric` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Current 18-position GB 11643 spelling with Annex A.1 address 110105, full nonfuture birth date, positive three-digit sequence and a MOD 11-2 control. | [Source](cn.md#cn-ric-provenance) |
| `cn.uscc` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Fixed 91350100 enterprise prefix, eight decimal draws and both derived controls. | [Source](cn.md#cn-uscc-provenance) |
| `co.codigo_postal` | LEXICAL_ONLY | NONE | One integer 110000..118999, padded to six. | [Source](co.md#co-codigo-postal-provenance) |
| `co.nit` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Nine-digit legal-person-series body 800000000–899999999. Construct and check RUT box 6 as a separate DV. The canonical value is box 5 alone. | [Source](co.md#co-nit-provenance) |
| `co.nuip` | SOURCE_CONSTRAINED | NONE | Prefix 2 to a nine-place, zero-filled suffix drawn in the EIS interval. | [Source](co.md#co-nuip-provenance) |
| `co.passport` | LEXICAL_ONLY | NONE | Fixed AN followed by 6 decimal draws. | [Source](co.md#co-passport-provenance) |
| `cr.codigo_postal` | LEXICAL_ONLY | NONE | One inclusive nextInt(10101, 10199) draw formatted with %05d. | [Source](cr.md#cr-codigo-postal-provenance) |
| `cr.cpf` | SOURCE_CONSTRAINED | NONE | Ordinary register 1 and two independent positive four-digit volume and seat fields 0001–9999. | [Source](cr.md#cr-cpf-provenance) |
| `cr.cpj` | SOURCE_CONSTRAINED | NONE | Fixed 3101, then inclusive 0–999,999 padded to 6 digits. This samples the 3-101 company class followed by six decimal consecutive positions. The registry keeps existing numeric registrations active. Alphanumeric assignments and historical MOD37 diagrams have separate scope. | [Source](cr.md#cr-cpj-provenance) |
| `cr.dimex` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | BCCR 2014 payment profile 1 + ISO numeric nationality 840 + a positive six-digit serial + a two-digit MOD37 control. | [Source](cr.md#cr-dimex-provenance) |
| `cr.passport` | SOURCE_CONSTRAINED | NONE | Traditional ordinary book only. Use one synthetic nine-digit cédula, register 1 and independently padded positive volume and seat. The biometric book and MRZ sequence are separate fields. | [Source](cr.md#cr-passport-provenance) |
| `cu.codigo_postal` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 10000 through 19999, rendered with %05d. | [Source](cu.md#cu-codigo-postal-provenance) |
| `cu.ni` | LEXICAL_ONLY | UNKNOWN | Ordinary Cuban identity-number layout for February 2004, YYMMDD, century indicator 6, two variable positions, tenth digit 0 and an opaque final digit. | [Source](cu.md#cu-ni-provenance) |
| `cu.passport` | LEXICAL_ONLY | UNKNOWN | Fixed B and six decimal draws. | [Source](cu.md#cu-passport-provenance) |
| `cv.codigo_postal` | LEXICAL_ONLY | NONE | One inclusive draw from 0 through 999 formatted as `1176%03d`. | [Source](cv.md#cv-codigo-postal-provenance) |
| `cw.crib` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Curaçao island 1, DAC type 7, a five-digit zero-padded serial field and a nonzero eighth digit, followed by the DAC control. | [Source](cw.md#cw-crib-provenance) |
| `cy.passport` | LEXICAL_ONLY | NONE | Fixed L followed by eight ordered decimal draws, as in the official 2020 ordinary specimen. | [Source](cy.md#cy-passport-provenance) |
| `cy.postal_code` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 0 through 9999, zero-padded to 4 digits. | [Source](cy.md#cy-postal-code-provenance) |
| `cy.vat` | CONTROL_CONSTRAINED | ALL | One zero-padded eight-digit body and its unique local check letter. | [Source](cy.md#cy-vat-provenance) |
| `cz.bank_account` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Construct the separately controlled six-digit prefix and ten-digit main field, followed by four bank digits. Prefix and main bodies are padded to five and nine digits. Where the units position would require ten, decrement the penultimate digit or change zero to one, then complete that component. | [Source](cz.md#cz-bank-account-provenance) |
| `cz.ico` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Seven positional 0..9 draws plus the ordinary ADDO control; no historical exception generation. | [Source](cz.md#cz-ico-provenance) |
| `cz.passport` | LEXICAL_ONLY | NONE | Seven ordered decimal draws in the historical regional lexical family, including leading zeros. | [Source](cz.md#cz-passport-qualification) |
| `cz.psc` | SOURCE_CONSTRAINED | NONE | One draw 10000–79999. | [Source](cz.md#cz-psc-provenance) |
| `cz.rc` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | CONDITIONAL | Ordinary complete dates 1854..2053; female month+50. Nine digits through 1953; ten digits from 1954 with nonzero ending. | [Source](cz.md#cz-rc-provenance) |
| `cz.vat` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | CONDITIONAL | Ordinary complete dates 1900..2053; female month+50. Nine digits through 1953; ten digits from 1954 with nonzero ending. | [Source](cz.md#cz-vat-provenance) |
| `de.id_nr` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Nonzero-leading ten-digit body with one doubled digit and one omitted digit; ISO control. | [Source](de.md#de-idnr-provenance) |
| `de.leitweg_id` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Select one of two unmodified published worked/test addresses. | [Source](de.md#de-leitweg-id-provenance) |
| `de.passport` | LEXICAL_ONLY | NONE | Current numeric-body subset: one initial CFGHJK draw followed by eight 1..9 decimal draws; no zero or all-letter current generation. | [Source](de.md#de-passport-provenance) |
| `de.personalausweis` | SOURCE_CONSTRAINED | NONE | Ordinary modern Personalausweis with the four-character LZ63 authority field from the BMI MUSTER card and five positions drawn from 1–9 and the approved letters. The example prefix already contains digits. | [Source](de.md#de-personalausweis-provenance) |
| `de.postleitzahl` | LEXICAL_ONLY | NONE | One zero-padded five-digit draw. | [Source](de.md#de-postleitzahl-provenance) |
| `de.steuernummer` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Select one official example per Land from the ELSTER tax and training office table. | [Source](de.md#de-steuernummer-provenance) |
| `de.svnr` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | One serial draw from 00–99 with area 13, day 010180 and initial A. | [Source](de.md#de-svnr-provenance) |
| `de.vat` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Nonzero-leading eight-digit body and ISO control. | [Source](eu.md#eu-vat-provenance-and-dispatch) |
| `de.w_idnr` | SOURCE_CONSTRAINED | UNKNOWN | DE, nine decimal base positions and the initial activity discriminator 00001 in compact form. | [Source](de.md#de-widnr-provenance) |
| `de.wkn` | SOURCE_CONSTRAINED | NONE | One digit then five characters from the 34-character alphabet. | [Source](de.md#de-wkn-provenance) |
| `dj.code_postal` | LEXICAL_ONLY | NONE | One inclusive draw from 1 through 5 formatted as `771%02d`. | [Source](dj.md#dj-code-postal-provenance) |
| `dk.cpr` | SOURCE_CONSTRAINED | NONE | Complete dates 1858..2057, official century-table seventh digit, positive serial, sex parity. | [Source](dk.md#dk-cpr-provenance) |
| `dk.passport` | LEXICAL_ONLY | NONE | Nine ordered decimal draws, preserving leading zeros. | [Source](dk.md#dk-passport-provenance) |
| `dk.postnummer` | LEXICAL_ONLY | NONE | One inclusive draw 0–9999, zero-padded to four digits. | [Source](dk.md#dk-postnummer-provenance) |
| `dk.vat` | CONTROL_CONSTRAINED | ALL | Nonzero-leading eight digits satisfying full weighted modulo 11. | [Source](dk.md#dk-vat-provenance) |
| `dm.passport` | LEXICAL_ONLY | UNKNOWN | Fixed R and 7 independent decimal draws. | [Source](dm.md#dm-passport-provenance) |
| `do.cedula` | LEXICAL_ONLY | UNKNOWN | Eleven-place JCE identity field with illustrated first group 001, seven variable digits and one opaque closing digit. | [Source](do.md#do-cedula-provenance) |
| `do.codigo_postal` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 10100 through 10199, zero-padded to 5 digits. The 101xx subset includes the operator’s own postcode. | [Source](do.md#do-codigo-postal-provenance) |
| `do.ncf` | SOURCE_CONSTRAINED | NONE | Fixed B01, then inclusive 1–99,999,999 padded to 8 digits. This samples the ordinary B01 fiscal-receipt field used since May 2018. Selecting a positive serial is library policy. Issuer authorization, historical A/P and electronic E receipts remain separate. | [Source](do.md#do-ncf-provenance) |
| `do.passport` | LEXICAL_ONLY | NONE | Historical Dominican SC ordinary-book visual field with seven decimal serial positions. | [Source](do.md#do-passport-provenance) |
| `do.rnc` | SOURCE_CONSTRAINED | UNKNOWN | DGII for-profit legal-person RNC with class 1, seven sequence digits and the final decimal verifier selected lexically. | [Source](do.md#do-rnc-provenance) |
| `dz.code_postal` | LEXICAL_ONLY | NONE | One inclusive nextInt(16000, 16099) draw formatted with %05d. | [Source](dz.md#dz-code-postal-provenance) |
| `dz.nif` | LEXICAL_ONLY | UNKNOWN | Inclusive 0–99,999,999 padded to 8 digits, then inclusive 0–9,999,999 padded to 7 digits. This samples the fifteen-position principal NIF field, retaining leading zeros. Qualifying subdivisions use twenty positions. The separate 2011 census reference has eighteen. | [Source](dz.md#dz-nif-provenance) |
| `dz.passport` | LEXICAL_ONLY | UNKNOWN | 7 decimal draws. | [Source](dz.md#dz-passport-provenance) |
| `ec.ci` | SOURCE_CONSTRAINED | UNKNOWN | Modern ten-place Ecuadorian NUI in the consular 30 family with seven variable positions and one opaque terminal digit. | [Source](ec.md#ec-ci-provenance) |
| `ec.codigo_postal` | LEXICAL_ONLY | NONE | One inclusive nextInt(10101, 10199) draw formatted with %06d. | [Source](ec.md#ec-codigo-postal-provenance) |
| `ec.passport` | LEXICAL_ONLY | UNKNOWN | Fixed B and one integer draw from 1463002 through 2463001. | [Source](ec.md#ec-passport-provenance) |
| `ec.ruc` | SOURCE_CONSTRAINED | NONE | Private society profile with province 17, class 9, a seven-digit extended sequence from 1000000–9999999 and principal-establishment suffix 001. | [Source](ec.md#ec-ruc-provenance) |
| `ee.isikukood` | CONTROL_CONSTRAINED | ALL | DG TAXUD Estonian personal TIN profile with one nonfuture date, sex/century digit 1–6, a same-day serial 001–710 and the two-pass control. | [Source](ee.md#ee-isikukood-provenance) |
| `ee.passport` | LEXICAL_ONLY | NONE | Fixed KG followed by seven ordered decimal draws. | [Source](ee.md#ee-passport-provenance) |
| `ee.registrikood` | LEXICAL_ONLY | UNKNOWN | Eight decimal places, including leading zeros, in the ordinary Estonian organisation registry-code field. | [Source](ee.md#ee-registrikood-provenance) |
| `ee.sihtnumber` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 0 through 99999, zero-padded to 5 digits. | [Source](ee.md#ee-sihtnumber-provenance) |
| `ee.vat` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Fixed 10, six drawn body digits and weighted modulo 10 control. | [Source](ee.md#ee-vat-provenance) |
| `eg.national_id` | SOURCE_CONSTRAINED | UNKNOWN | February 2004 civil date, Cairo code 01, three decimal sequence positions, parity position 1 and one opaque digit. | [Source](eg.md#eg-national-id-provenance) |
| `eg.passport` | LEXICAL_ONLY | UNKNOWN | Fixed A followed by eight independent decimal draws. The Egyptian insurance service illustrates the A initial. | [Source](eg.md#eg-passport-qualification) |
| `eg.postcode` | LEXICAL_ONLY | NONE | One inclusive nextInt(3759901, 3759999) draw formatted with %07d. | [Source](eg.md#eg-postcode-provenance) |
| `eg.tn` | LEXICAL_ONLY | UNKNOWN | Inclusive 0–9,999 padded to 4 digits, then inclusive 0–99,999 padded to 5 digits. This samples the ETA e-commerce TRN field. UIN, branch code, historical taxpayer file references and register allocation have separate scopes. | [Source](eg.md#eg-tn-provenance) |
| `es.cae` | SOURCE_CONSTRAINED | UNKNOWN | Modern Spanish CAE under the post-April-2005 layout with ES000, illustrated office 02 and activity DP, three decimal sequence digits and an opaque uppercase control. | [Source](es.md#es-cae-provenance) |
| `es.ccc` | CONTROL_CONSTRAINED | ALL | Four institution digits, four office digits and ten account digits are independently drawn. Insert the two computed domestic controls between office and account. | [Source](es.md#es-ccc-provenance) |
| `es.cups` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Electricity CUPS without extension: ES, example distributor 0987, twelve point digits, then the two P.O. 10.8 control letters. | [Source](es.md#es-cups-provenance) |
| `es.dni` | CONTROL_CONSTRAINED | ALL | Default eight-digit DNI body+letter; optional exact X/Y/Z NIE+seven digits+letter. | [Source](es.md#es-dni-nie-provenance) |
| `es.nss` | SOURCE_CONSTRAINED | UNKNOWN | Spanish RED post-March-1992 NSS/NAF spelling using province 01, leading serial digit 1, seven other serial places and two opaque controls. | [Source](es.md#es-nss-provenance) |
| `es.passport` | LEXICAL_ONLY | NONE | Three A-Z draws then six decimal draws, selecting the 2009 ordinary three-letter lexical subset. | [Source](es.md#es-passport-provenance) |
| `es.postal_code` | SOURCE_CONSTRAINED | NONE | One draw 1000–52999 with five-position zero padding. | [Source](es.md#es-postal-code-provenance) |
| `es.referencia_catastral` | SOURCE_CONSTRAINED | UNKNOWN | Rural LDC exchange field, 13077A018, parcel 00001–99999, property 0000, then two literal dashes. | [Source](es.md#es-referencia-catastral-provenance) |
| `es.vat` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Exactly one DNI/NIE Faker call; national personal NIF digits/letter only. | [Source](es.md#es-nif-provenance) |
| `et.fin` | — | UNKNOWN | Fayda issues the permanent FIN by a confidential process. A national control specification and an independently established test domain remain open. | [Source](et.md#et-fin-provenance) |
| `et.postcode` | LEXICAL_ONLY | NONE | 1000, 1150, 3000 and 3020 in the published carrier table. | [Source](et.md#et-postcode-source-blocker) |
| `eu.banknote` | SOURCE_CONSTRAINED | UNKNOWN | First-series euro banknote serial commissioned under S, restricted to initial decimal 0, another nine decimal positions and a lexical final digit. | [Source](eu.md#eu-banknote-provenance) |
| `eu.ecnumber` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Ordinary EINECS stems 200001–299999 with a one-digit weighted residue, grouped 3-3-1. For residue ten move the units by one within the same ten-stem block. | [Source](eu.md#eu-ecnumber-provenance) |
| `eu.eori` | LEXICAL_ONLY | NONE | GB or XI followed by 12 local decimal draws; GB default. Ordinary documented lexical subset only. | [Source](eu.md#eu-eori-provenance) |
| `eu.excise` | SOURCE_CONSTRAINED | NONE | Select one of eleven published Danish EMCS test operators in source order. | [Source](eu.md#eu-excise-provenance) |
| `eu.nace_rev2` | SOURCE_CONSTRAINED | NONE | One uniform draw over all 996 members in the enacted hierarchy order. | [Source](eu.md#eu-nace-classification) |
| `eu.nace_rev2_1` | SOURCE_CONSTRAINED | NONE | One uniform draw over all 1047 members in the enacted hierarchy order. | [Source](eu.md#eu-nace-classification) |
| `eu.oss` | SOURCE_CONSTRAINED | UNKNOWN | Non-Union scheme EU number for Austria with numeric code 040, five serial positions and an opaque decimal check. | [Source](eu.md#eu-oss-provenance) |
| `eu.vat` | DELEGATED | DELEGATED | Selected national delegate; DE stable default; national canonical prefix added without country draw. | [Source](eu.md#eu-vat-provenance-and-dispatch) |
| `fi.associationid` | SOURCE_CONSTRAINED | NONE | Positive unpadded decimal serial from 1 through 999999 under the association registration regime before 18 September 2019. | [Source](fi.md#fi-associationid-provenance) |
| `fi.hetu` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Use a complete date in 1800–2099 up to the reference day, a classic century marker (+, - or A) and an individual number from 002 to 899 with the appropriate sex parity. | [Source](fi.md#fi-hetu-provenance) |
| `fi.passport` | LEXICAL_ONLY | NONE | Two A-Z draws then seven decimal draws. | [Source](fi.md#fi-passport-provenance) |
| `fi.postinumero` | LEXICAL_ONLY | NONE | One inclusive draw 0–9999, zero-padded to four digits, followed by 0. | [Source](fi.md#fi-postinumero-provenance) |
| `fi.vat` | CONTROL_CONSTRAINED | ALL | Seven body digits plus Finnish Business-ID control. | [Source](fi.md#fi-vat-provenance) |
| `fi.veronumero` | SOURCE_CONSTRAINED | NONE | ten published file examples 999999999990 through 999999999999, first mulberry32 draw 0–9; seed 42 999999999996 | [Source](fi.md#fi-veronumero-provenance) |
| `fi.ytunnus` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Draw a six-digit prefix from 000000 to 999999. A second draw selects a final body digit that gives a representable check digit. | [Source](fi.md#fi-ytunnus-provenance) |
| `fj.passport` | LEXICAL_ONLY | NONE | Six-digit Fijian visual passport field in the receiving specification and worked transaction. | [Source](fj.md#fj-passport-provenance) |
| `fj.tin` | LEXICAL_ONLY | UNKNOWN | Fixed 29, then inclusive 0–99,999,999 padded to 8 digits. This samples the TPOS-era 29 series with eight more digits. Continued registrations in the earlier nine-place series remain separately accepted. | [Source](fj.md#fj-tin-provenance) |
| `fo.postnummar` | LEXICAL_ONLY | NONE | Three domestic digits from 100 through 999. | [Source](fo.md#fo-postnummar-provenance) |
| `fo.vn` | LEXICAL_ONLY | UNKNOWN | Inclusive 0–999,999 padded to 6 digits. This samples the six-digit Treasury supplier field. TAKS describes consecutive allocation. The nine-place personal P-number has separate rules. | [Source](fo.md#fo-vn-provenance) |
| `fr.code_postal` | LEXICAL_ONLY | NONE | One zero-padded five-digit draw. | [Source](fr.md#fr-code-postal-provenance) |
| `fr.nif` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Choose a leading digit 0–3, pad the following nine decimal body positions, and append the three-position remainder modulo 511. | [Source](fr.md#fr-nif-provenance) |
| `fr.nir` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Complete date 1900..2099 projected to YYMM; sex 1/2, fixed 77131, order 001..999 and 97 complement. | [Source](fr.md#fr-nir-provenance) |
| `fr.passport` | LEXICAL_ONLY | NONE | Two decimal draws, two draws from ABCDEFHIKLPRTVXYZ, then five decimal draws. Historical ANSSI letter subset is a sampling policy, not a modern rejection rule. | [Source](fr.md#fr-passport-provenance) |
| `fr.siren` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | One inclusive eight-digit body draw 10000000..99999999 plus forward Luhn control. | [Source](fr.md#fr-siren-provenance) |
| `fr.siret` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | One ordinary non-La-Poste SIREN body/control, four-digit sequence 0000..9999 and complete-number Luhn. Body 35600000 maps to 35600001 without another draw. | [Source](fr.md#fr-siret-provenance) |
| `fr.vat` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Draw a number from 10,000,000 to 99,999,999. Append a Luhn check digit, compute the two-digit VAT key and place it before the body. The nonzero first digit is a sampling choice. | [Source](fr.md#fr-tva-provenance) |
| `gb.company_number` | LEXICAL_ONLY | NONE | Inclusive 00000000..09999999 rendered as exactly eight digits. | [Source](gb.md#gb-company-number-provenance) |
| `gb.nhs` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | 999, six locally drawn decimal digits and the NHS check digit. Draw a new serial for an unusable body. | [Source](gb.md#gb-nhs-provenance) |
| `gb.nino` | SOURCE_CONSTRAINED | NONE | Use the fixed prefix AB, six digits from 000000 to 999999 and a suffix of A, B, C or D. | [Source](gb.md#gb-nino-provenance) |
| `gb.passport` | LEXICAL_ONLY | NONE | Nine sequential decimal draws across the full structural envelope, without prefix, allocation or final-control restrictions. | [Source](gb.md#gb-passport-provenance) |
| `gb.postcode` | LEXICAL_ONLY | NONE | Fixed M, two ordered digit draws and two permitted inward-letter draws. | [Source](gb.md#gb-postcode-provenance) |
| `gb.sort_code` | LEXICAL_ONLY | NONE | Six decimal digits with leading zeros preserved. | [Source](gb.md#gb-sort-code-provenance) |
| `gb.upn` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Permanent school UPN using the DfE worked authority/school pair 801/2000. Choose a two-digit academic-year ending 00–25 and a three-digit serial 001–999, then calculate the initial letter. | [Source](gb.md#gb-upn-provenance) |
| `gb.utr` | CONTROL_CONSTRAINED | ALL | Nine-digit body 0..999999999 plus leading HMRC control. | [Source](gb.md#gb-utr-provenance) |
| `gb.vat` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | GB + seven-digit body 2000000..8999999 + ordinary MOD97 two-digit complement. | [Source](gb.md#gb-vat-provenance) |
| `gd.passport` | LEXICAL_ONLY | UNKNOWN | Fixed G and 7 independent decimal draws. | [Source](gd.md#gd-passport-provenance) |
| `gd.tin` | LEXICAL_ONLY | UNKNOWN | Generate the six pre-G-TAX remittance positions with leading zeros. The successor identifiers and longer VAT registrations have separate scope. | [Source](gd.md#gd-tin-provenance) |
| `ge.nid` | SOURCE_CONSTRAINED | NONE | Historical administrative field 01, office 001 and positive six-digit serial 000001–999999 under the 2005 formation rules. | [Source](ge.md#ge-nid-provenance) |
| `ge.passport` | LEXICAL_ONLY | NONE | Chosen fixed 25AA, then one draw in 1..5 and four ordered draws in 0..5; 6,480 lexical strings. | [Source](ge.md#ge-passport-provenance) |
| `ge.postcode` | LEXICAL_ONLY | NONE | One inclusive nextInt(0, 9999) draw, zero-padded to 4 digits. | [Source](ge.md#ge-postcode-provenance) |
| `gh.organisational_tin` | SOURCE_CONSTRAINED | UNKNOWN | Ghana organisational TIN in the jurisdiction sheet’s C00 limited-company class with the eight decimal suffix positions illustrated in GSS IBES item J1. Other classes, subseries and register allocation remain outside this generator. | [Source](gh.md#gh-organisational-tin-provenance) |
| `gh.passport` | LEXICAL_ONLY | UNKNOWN | H + seven decimal draws | [Source](gh.md#gh-passport-provenance) |
| `gh.postcode` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 0 through 999, rendered with AK%03d. | [Source](gh.md#gh-postcode-provenance) |
| `gn.nifp` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Draw an eight-significant-digit body and append its standard Luhn digit. | [Source](gn.md#gn-nifp-provenance) |
| `gr.amka` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Choose a complete date from 1900-01-01 through the earlier of the reference day and 2099-12-31. Write it as DDMMYY, append a serial from 0001 to 9999 and calculate the Luhn digit. | [Source](gr.md#gr-amka-provenance) |
| `gr.passport` | SOURCE_CONSTRAINED | NONE | Fixed AA plus seven ordered decimal draws. | [Source](gr.md#gr-passport-provenance) |
| `gr.tk` | LEXICAL_ONLY | NONE | Fixed illustrated 151 prefix followed by one inclusive draw 0–99, zero-padded to two digits. | [Source](gr.md#gr-tk-provenance) |
| `gr.vat` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Nine-digit current entity-shaped AFM subset: body starts 7/8/9, seven further body digits including zeros, then the corroborated control. | [Source](gr.md#gr-vat-provenance) |
| `gt.codigo_postal` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 1051 through 1068, zero-padded to 5 digits. Guatemala department 01051–01068 municipal/locality subset. | [Source](gt.md#gt-codigo-postal-provenance) |
| `gt.cui` | SOURCE_CONSTRAINED | UNKNOWN | Eight assigned CUI positions, a lexical ninth verifier and the fixed Guatemala department and municipality fields 01/01. | [Source](gt.md#gt-cui-provenance) |
| `gt.nit` | LEXICAL_ONLY | UNKNOWN | Conventional eight-position SAT NIT with a seven-place body and one character from 0–9 or K. | [Source](gt.md#gt-nit-provenance) |
| `gt.passport` | SOURCE_CONSTRAINED | UNKNOWN | First nine positions of one synthetic Guatemala City CUI. | [Source](gt.md#gt-passport-provenance) |
| `gw.postcode` | LEXICAL_ONLY | NONE | Four ECOWAS office examples, 1000, 5000, 6000 and 9100. | [Source](gw.md#gw-postcode-source-blocker) |
| `gy.passport` | LEXICAL_ONLY | UNKNOWN | Fixed R and 7 independent decimal draws. | [Source](gy.md#gy-passport-provenance) |
| `gy.postcode` | LEXICAL_ONLY | NONE | One inclusive draw from 2210200 through 2210299 formatted as `%07d`. | [Source](gy.md#gy-postcode-provenance) |
| `global.air_waybill` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Use mock prefix 000 and a zero-padded seven-digit serial with its remainder. | [Source](international.md#global-air-waybill-provenance) |
| `global.bic` | LEXICAL_ONLY | NONE | LEXICAL_ONLY BIC8: four A-Z prefix characters, exact DE or RO (default DE), two suffix characters from 0-9A-Z. No branch or directory allocation. | [Source](banking-and-securities.md#global-bic-provenance) |
| `global.bitcoin` | — | UNKNOWN | The reviewed sources establish no independently qualified safe generation domain for this identity. | [Source](banking-and-securities.md#global-bitcoin-provenance) |
| `global.cas_rn` | — | ALL | The local parser cannot verify allocation. A CAS-authorised testing series for generation remains unqualified. | [Source](international.md#global-cas-rn-provenance) |
| `global.cfi` | SOURCE_CONSTRAINED | NONE | Fixed ES ordinary shares plus four independent choices: VNRE / TU / OPF / BRN (72 combinations). | [Source](banking-and-securities.md#global-cfi-provenance) |
| `global.cusip` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Eight decimal draws, then the CGS control. | [Source](banking-and-securities.md#global-cusip-provenance) |
| `global.doi` | LEXICAL_ONLY | NONE | Fixed illustrative 10.1000/stdnum. followed by 16 consecutive inclusive 0..15 lowercase hexadecimal draws. | [Source](publications-and-products.md#global-doi-provenance) |
| `global.duns` | LEXICAL_ONLY | NONE | Nine digits from 001000000 to 999999999 inclusive. | [Source](international.md#global-duns-provenance) |
| `global.eic` | — | UNKNOWN | ENTSO-E restricts the algorithm to checking allocated codes or allocation by an authorised issuing office. | [Source](international.md#global-eic-provenance) |
| `global.eid` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Two designated EIDs in GSMA SGP.23-3 Annex A.1. | [Source](international.md#global-eid-provenance) |
| `global.eui48` | SOURCE_CONSTRAINED | NONE | The IANA documentation block 00-00-5E-00-53-00 through 00-00-5E-00-53-FF. | [Source](international.md#global-eui48-provenance) |
| `global.figi` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Fixed BBG profile, eight 31-character alphabet draws, then the FIGI control. | [Source](banking-and-securities.md#global-figi-provenance) |
| `global.gln` | CONTROL_CONSTRAINED | ALL | Draw 12 digits from 0 to 9 and append the GS1 MOD 10 check digit. The generator does not check prefix allocation. | [Source](publications-and-products.md#global-gln-provenance) |
| `global.grid` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | A1 and IFPI’s example issuer 2425G, ten independent uppercase base-36 release characters, then the GRid control. | [Source](publications-and-products.md#global-grid-provenance) |
| `global.gtin12` | CONTROL_CONSTRAINED | ALL | Draw 11 digits from 0 to 9 and append the GS1 MOD 10 check digit. The generator does not check prefix allocation. | [Source](publications-and-products.md#global-gtin12-provenance) |
| `global.gtin13` | CONTROL_CONSTRAINED | ALL | Draw 12 digits from 0 to 9 and append the GS1 MOD 10 check digit. The generator does not check prefix allocation. | [Source](publications-and-products.md#global-gtin13-provenance) |
| `global.gtin14` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Draw a grouping indicator from 1 to 8, draw twelve more digits and append the GS1 MOD 10 check digit. This construction establishes no link to an existing base GTIN or packaging relationship. | [Source](publications-and-products.md#global-gtin14-provenance) |
| `global.gtin8` | CONTROL_CONSTRAINED | ALL | Draw 7 digits from 0 to 9 and append the GS1 MOD 10 check digit. The generator does not check prefix allocation. | [Source](publications-and-products.md#global-gtin8-provenance) |
| `global.iban` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Exact DE (default) or RO local structural subset: DE eight numeric bank positions plus ten numeric account positions; RO four alphabetic bank positions plus sixteen alphanumeric account positions. International check digits only. | [Source](banking-and-securities.md#global-iban-provenance) |
| `global.iccid` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Two designated operational-profile test ICCIDs in GSMA SGP.23-3. | [Source](international.md#global-iccid-provenance) |
| `global.imei` | CONTROL_CONSTRAINED | ALL | Draw fourteen digits without checking TAC allocation, then append the Luhn display check digit. | [Source](international.md#global-imei-provenance) |
| `global.imeisv` | SOURCE_CONSTRAINED | NONE | 14 local decimal draws and one SVN draw 0..98 padded to 2 positions; reserved 99 never generated. | [Source](international.md#global-imeisv-provenance) |
| `global.imo` | CONTROL_CONSTRAINED | ALL | Six local decimal draws: first 1..9, next five 0..9, then weighted MOD10 control. Nonzero-leading local synthetic subset, not issuer allocation. | [Source](international.md#global-imo-provenance) |
| `global.imsi` | SOURCE_CONSTRAINED | NONE | Two exact IMSI responses from the ETSI SIM simulator. | [Source](international.md#global-imsi-provenance) |
| `global.isan` | CONTROL_CONSTRAINED | ALL | 16 consecutive inclusive 0..15 hex digit draws followed by exact ISAN control. | [Source](publications-and-products.md#global-isan-provenance) |
| `global.isbn10` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Group 0 + eight decimal body draws + historical MOD11 control 0..9/X. | [Source](publications-and-products.md#global-isbn10-provenance) |
| `global.isbn13` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | 9780 + eight decimal body draws + GS1 MOD10 control. | [Source](publications-and-products.md#global-isbn13-provenance) |
| `global.isil` | SOURCE_CONSTRAINED | NONE | KR- followed by expansion 0, public-library type 1, area 011, six reserved zeros and a locally chosen three-digit serial 001–999. The area and reserved field follow the dated National Library of Korea diagram. No allocation or institutional identity is inferred. | [Source](publications-and-products.md#global-isil-provenance) |
| `global.isin` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | DE000 + one inclusive 0..999999 draw padded to six numeric WKN-shaped characters + international MOD10 control. | [Source](banking-and-securities.md#global-isin-provenance) |
| `global.ismn` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | 97903 + seven decimal draws + GS1 MOD10 control; four-digit registrant-shaped/four-digit item-shaped body only. Fixed 3 is library policy, not publisher allocation. | [Source](publications-and-products.md#global-ismn-provenance) |
| `global.isni` | CONTROL_CONSTRAINED | ALL | Fifteen consecutive inclusive 0..9 digit draws followed by exact MOD11-2 control. No issuer prefix or allocation subset. | [Source](publications-and-products.md#global-isni-provenance) |
| `global.iso6346` | CONTROL_CONSTRAINED | ALL | Draw three owner letters (A–Z), choose U, J or Z, draw six serial digits and calculate the MOD 11 check digit. A remainder of 10 gives a check digit of 0 without a redraw. The generator does not check prefix licensing. | [Source](international.md#global-iso6346-provenance) |
| `global.isrc` | SOURCE_CONSTRAINED | NONE | Use the fixed USAAA prefix and reference year 20. Draw a number from 0 to 99999 and pad it to five digits. The generator chooses AAA and 20 without verifying allocation or an assignment date. | [Source](publications-and-products.md#global-isrc-provenance) |
| `global.issn` | CONTROL_CONSTRAINED | ALL | Draw a first digit from 0 to 8, then six more digits and append the MOD 11 check character (0–9 or X). The generator does not check whether a range is allocated or reserved. | [Source](publications-and-products.md#global-issn-provenance) |
| `global.iswc` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Literal T + one inclusive 1..999999999 body draw padded to nine digits + dedicated weighted control. Local structural construction only. | [Source](publications-and-products.md#global-iswc-provenance) |
| `global.lei` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Start with the example prefix 5067 and the reserved positions 00. Draw twelve characters from 0–9 and A–Z, then compute the MOD 97 check digits in 02–98. The generator does not verify reservation or assignment. | [Source](banking-and-securities.md#global-lei-provenance) |
| `global.meid` | — | UNKNOWN | Even the TIA test/prototype blocks require assignment. No public synthetic serial domain was established. | [Source](international.md#global-meid-provenance) |
| `global.mic` | LEXICAL_ONLY | NONE | Four independent draws from 0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ; lexical only. | [Source](banking-and-securities.md#global-mic-provenance) |
| `global.orcid` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Fixed 00000002 + seven consecutive inclusive 0..9 decimal draws + MOD11-2 control; finite 10^7-body subset of a documented typical numbering block. | [Source](publications-and-products.md#global-orcid-provenance) |
| `global.payment_card_pan` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | One local draw selects one of four exact published Visa Acceptance sandbox specimens; finite sample selection only, never arbitrary IIN or account generation. | [Source](banking-and-securities.md#global-payment-card-pan-provenance) |
| `global.rf_creditor_reference` | CONTROL_CONSTRAINED | ALL | One length draw 1..21, then one draw per character from 0..9A..Za..z; canonical 02..98 control; no retries. | [Source](banking-and-securities.md#global-rf-creditor-reference-provenance) |
| `global.ror` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Encode integers from 0 through 200000000, padded to six base-32 positions. | [Source](publications-and-products.md#global-ror-provenance) |
| `global.sedol` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Modern body only: one consonant followed by five digits or consonants, then the LSEG MOD10 control. | [Source](banking-and-securities.md#global-sedol-provenance) |
| `global.sepa_creditor_identifier` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | The Bundesbank test creditor with a creditor-selected three-decimal business code. | [Source](banking-and-securities.md#global-sepa-creditor-identifier-provenance) |
| `global.sscc` | CONTROL_CONSTRAINED | ALL | Draw 17 digits from 0 to 9 and append the GS1 MOD 10 check digit. The generator does not check prefix allocation. | [Source](publications-and-products.md#global-sscc-provenance) |
| `global.uetr` | LEXICAL_ONLY | NONE | Generate UUIDv4-shaped payment fixtures using the local mulberry32 stream. | [Source](banking-and-securities.md#global-uetr-provenance) |
| `global.upi` | CONTROL_CONSTRAINED | ALL | Sample all nine body positions independently and compute the ISO 4914:2021 control. | [Source](banking-and-securities.md#global-upi-provenance) |
| `global.vin` | SOURCE_CONSTRAINED | CONDITIONAL | The fictional French manufacturer and vehicle descriptor from ISO 3779 Annex A.4 with a six-digit sequential field. | [Source](international.md#global-vin-provenance) |
| `global.visan` | CONTROL_CONSTRAINED | ALL | 24 consecutive inclusive 0..15 hex digit draws followed by exact ISAN and complete V-ISAN controls, excluding the first from the second calculation. | [Source](publications-and-products.md#global-visan-provenance) |
| `hk.brn` | SOURCE_CONSTRAINED | NONE | Choose one of three official illustrative values in the fixed order ordinary BRN, converted local company, then converted non-Hong Kong company. | [Source](hk.md#hk-brn-provenance) |
| `hk.hkid` | LEXICAL_ONLY | NONE | Use the one-letter civil number in the Digital Policy Office schema. Draw A–Z and six padded digits. Omit the detached processing character. This domain exercises the bare civil number and does not satisfy tax reporting that requires the processing character. | [Source](hk.md#hk-hkid-provenance) |
| `hn.codigo_postal` | LEXICAL_ONLY | NONE | The published government institutional code 11101. | [Source](hn.md#hn-postcode-source-conflict) |
| `hr.passport` | LEXICAL_ONLY | NONE | Nine ordered decimal draws, preserving leading zeros. | [Source](hr.md#hr-passport-provenance) |
| `hr.postanski_broj` | LEXICAL_ONLY | NONE | Fixed illustrated 100 prefix followed by one inclusive draw 0–99, zero-padded to two digits. | [Source](hr.md#hr-postanski-broj-provenance) |
| `hr.vat` | CONTROL_CONSTRAINED | ALL | Ten decimal body digits followed by the OIB ISO 7064 MOD 11,10 check digit. | [Source](hr.md#hr-vat-provenance) |
| `ht.code_postal` | LEXICAL_ONLY | NONE | One inclusive draw from 6100 through 6199 formatted as `HT%04d`. | [Source](ht.md#ht-code-postal-provenance) |
| `ht.passport` | LEXICAL_ONLY | UNKNOWN | Fixed PP and seven decimal draws. | [Source](ht.md#ht-passport-provenance) |
| `hu.adoazonosito` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Initial 8; day count 00000..99999 from 1867-01-01 through 2140-10-15; serial 000..999, decimal control. | [Source](hu.md#hu-adoazonosito-provenance) |
| `hu.iranyitoszam` | SOURCE_CONSTRAINED | NONE | One inclusive draw 1000–9999. | [Source](hu.md#hu-iranyitoszam-provenance) |
| `hu.passport` | LEXICAL_ONLY | NONE | Fixed AA plus seven ordered decimal draws in the ordinary lexical subset. | [Source](hu.md#hu-passport-provenance) |
| `hu.vat` | CONTROL_CONSTRAINED | ALL | Seven decimal body digits plus community VAT-core control. | [Source](hu.md#hu-vat-provenance) |
| `id.kode_pos` | LEXICAL_ONLY | NONE | One integer 10000..99999, padded to five. | [Source](id.md#id-kode-pos-provenance) |
| `id.nik` | SOURCE_CONSTRAINED | NONE | Domestic 327605 region from the Semarang registrar’s hypothetical examples, a 1985 date with the documented female day offset when selected and a positive four-digit SIAK sequence. | [Source](id.md#id-nik-provenance) |
| `id.npwp` | SOURCE_CONSTRAINED | UNKNOWN | Historical 15-digit non-NIK headquarters profile, 12 + seven decimal positions + 072000. | [Source](id.md#id-npwp-provenance) |
| `ie.cro_company_number` | LEXICAL_ONLY | UNKNOWN | One positive decimal integer from 1000 through 999999, without padding. These four- to six-digit widths occur in CRO Gazettes. | [Source](ie.md#ie-cro-company-number-provenance) |
| `ie.eircode` | SOURCE_CONSTRAINED | NONE | Fixed A65 routing key followed by four independent draws 0–24 indexing 0123456789ACDEFHKNPRTVWXY in order. | [Source](ie.md#ie-eircode-provenance) |
| `ie.passport` | LEXICAL_ONLY | NONE | One P/L draw, one A-Z draw, then seven decimal draws; historical S-six family is not generated. | [Source](ie.md#ie-passport-provenance) |
| `ie.pps` | CONTROL_CONSTRAINED | ALL | Ordinary eight-character historical form: seven digits+PPS modulo 23 letter. | [Source](ie.md#ie-pps-provenance) |
| `ie.vat` | CONTROL_CONSTRAINED | ALL | Use the modern eight-character form with seven digits and a check letter calculated modulo 23. Omit the suffix. | [Source](ie.md#ie-vat-provenance) |
| `il.hp` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Domestic company prefixes 51 and 52, six decimal serial positions and the SI 4186 check digit. | [Source](il.md#il-hp-provenance) |
| `il.idnr` | CONTROL_CONSTRAINED | ALL | Draw eight decimal body positions, retaining any leading zeros, then apply the Israeli healthcare field MOD10 equation. | [Source](il.md#il-idnr-provenance) |
| `il.mikud` | LEXICAL_ONLY | NONE | One inclusive integer 0..9999999, left padded to 7 digits | [Source](il.md#il-mikud-provenance) |
| `in.aadhaar` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Choose one unchanged value from the five UIDAI test UIDs. | [Source](in.md#in-aadhaar-provenance) |
| `in.cin` | SOURCE_CONSTRAINED | NONE | Use U01122GJ2022PTC and select a six-digit registration serial between 134700 and 134799. | [Source](in.md#in-cin-provenance) |
| `in.din` | LEXICAL_ONLY | UNKNOWN | Generate eight padded digits for the MCA director identification field. A leading zero is significant. The legally issued DIN and individual director appointment require authority records. | [Source](in.md#in-din-provenance) |
| `in.epic` | SOURCE_CONSTRAINED | UNKNOWN | Standard EPIC with illustrative FUSN prefix ABC, six decimal serial positions and one opaque control. | [Source](in.md#in-epic-provenance) |
| `in.gstin` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | CONDITIONAL | Ordinary Chhattisgarh spelling 22, one synthetic company PAN, 1Z, then a receiver-derived base-36 control. | [Source](in.md#in-gstin-provenance) |
| `in.ifsc` | LEXICAL_ONLY | NONE | All structural combinations with a fixed fifth-position zero. | [Source](in.md#in-ifsc-provenance) |
| `in.llpin` | LEXICAL_ONLY | UNKNOWN | Three A–Z draws followed by one integer from 0 through 9999 padded to four digits. Domestic certificate profile only. | [Source](in.md#in-llpin-provenance) |
| `in.pan` | SOURCE_CONSTRAINED | UNKNOWN | Three uppercase series letters, company class C, synthetic initial A, a four-place nonzero serial and an opaque alphabetic check. | [Source](in.md#in-pan-provenance) |
| `in.passport` | LEXICAL_ONLY | NONE | Fixed illustrated A plus seven ordered decimal draws. | [Source](in.md#in-passport-provenance) |
| `in.pin` | LEXICAL_ONLY | NONE | One draw 100000–999999. | [Source](in.md#in-pin-provenance) |
| `in.tan` | SOURCE_CONSTRAINED | UNKNOWN | MUM jurisdiction, N holder initial, five-place serial 00001–99999 and a lexical uppercase check. | [Source](in.md#in-tan-provenance) |
| `in.udyam` | LEXICAL_ONLY | UNKNOWN | Standard-portal UDYAM followed by two A–Z draws, a two-digit field and a seven-digit serial. Both numeric fields are zero-padded. | [Source](in.md#in-udyam-provenance) |
| `iq.postcode` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 61000 through 61099, rendered with %05d. | [Source](iq.md#iq-postcode-provenance) |
| `ir.passport` | LEXICAL_ONLY | NONE | Fixed S followed by eight decimal draws. | [Source](ir.md#ir-passport-provenance) |
| `ir.postcode` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 1631710000 through 1631719999, rendered with %010d. | [Source](ir.md#ir-postcode-provenance) |
| `is.kennitala` | SOURCE_CONSTRAINED | NONE | Select one of the six published fictional personal kennitölur with one local draw. | [Source](is.md#is-kennitala-provenance) |
| `is.postnumer` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 100 through 999, zero-padded to 3 digits. Generation uses nonzero leading digits. | [Source](is.md#is-postnumer-provenance) |
| `is.vsk` | LEXICAL_ONLY | UNKNOWN | One decimal draw from 0 through 999999 padded to the six positions of the 2026 tax software field. | [Source](is.md#is-vsk-provenance) |
| `it.aic` | CONTROL_CONSTRAINED | ALL | A leading zero, one draw from 0 through 9999999 padded to seven payload digits and the direct decimal residue. Human-medicine package AIC. | [Source](it.md#it-aic-provenance) |
| `it.cap` | SOURCE_CONSTRAINED | NONE | Three draws for two digits, allowed third digit and two digits. | [Source](it.md#it-cap-provenance) |
| `it.codice_fiscale` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Complete date 2000..2099; artificial CVCVCV surname/name consonants; sex day offset; fixed H501; ordinary control. | [Source](it.md#it-codice-fiscale-provenance) |
| `it.partita_iva` | CONTROL_CONSTRAINED | ALL | Ten decimal body digits and Luhn control. | [Source](it.md#it-partita-iva-provenance) |
| `it.passport` | LEXICAL_ONLY | NONE | Fixed historical YA series then seven decimal draws, following the Polizia 2010 ordinary-book description; library lexical policy without current-allocation inference. | [Source](it.md#it-passport-provenance) |
| `jm.passport` | LEXICAL_ONLY | NONE | Machine-readable Jamaican ordinary-book visual field A followed by seven decimal digits. | [Source](jm.md#jm-passport-provenance) |
| `jm.trn` | SOURCE_CONSTRAINED | UNKNOWN | Fixed 0, then inclusive 0–99,999,999 padded to 8 digits. This samples the organisation series beginning with zero as documented at the time of the TAJ jurisdiction response. Personal TRNs and branch suffixes stay outside this construction. | [Source](jm.md#jm-trn-provenance) |
| `jo.postcode` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 11100 through 11199, rendered with %05d. | [Source](jo.md#jo-postcode-provenance) |
| `jp.corporate_number` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Fix 700000, draw six decimal serial digits and prepend the statutory check digit. | [Source](jp.md#jp-corporate-number-provenance) |
| `jp.individual_number` | — | ALL | No approved synthetic individual-number range was established. | [Source](jp.md#jp-individual-number-provenance) |
| `jp.invoice_registration_number` | SOURCE_CONSTRAINED | UNKNOWN | The two NTA illustrated invoice and receipt values in publication order. | [Source](jp.md#jp-invoice-registration-number-provenance) |
| `jp.passport` | LEXICAL_ONLY | NONE | Two A-Z letter draws followed by seven decimal draws; no inferred validity, document class or permanent-holder identifier. | [Source](jp.md#jp-passport-provenance) |
| `jp.postcode` | LEXICAL_ONLY | NONE | One zero-padded seven-digit draw. | [Source](jp.md#jp-postcode-provenance) |
| `ke.pin` | SOURCE_CONSTRAINED | UNKNOWN | KRA PINOfBuyer P-class entity field with nine decimal positions and one uppercase ASCII letter. The suffix is chosen lexically, without an issuer equation. | [Source](ke.md#ke-pin-provenance) |
| `ke.postcode` | LEXICAL_ONLY | NONE | One inclusive nextInt(100, 199) draw formatted with %05d. | [Source](ke.md#ke-postcode-provenance) |
| `kg.postcode` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 720000 through 720099, rendered with %06d. | [Source](kg.md#kg-postcode-provenance) |
| `kh.passport` | LEXICAL_ONLY | UNKNOWN | Fixed N0 and 7 independent decimal draws. | [Source](kh.md#kh-passport-provenance) |
| `kh.postal_code` | LEXICAL_ONLY | NONE | One inclusive nextInt(10000, 259999) draw, zero-padded to 6 digits. | [Source](kh.md#kh-postal-code-provenance) |
| `ki.postcode` | LEXICAL_ONLY | NONE | One inclusive draw from 1 through 18 formatted as `KI01%02d`. | [Source](ki.md#ki-postcode-provenance) |
| `km.code_postal` | LEXICAL_ONLY | NONE | The three published island bands, 99000 through 99699. | [Source](km.md#km-code-postal-provenance) |
| `kn.postal_code` | LEXICAL_ONLY | NONE | One inclusive draw from 1 through 99 formatted as `KN01%02d`. | [Source](kn.md#kn-postal-code-provenance) |
| `kr.brn` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Fixed 10181 corporate prefix, one serial draw from 0001 through 9999, then arithmetic check digit. | [Source](kr.md#kr-brn-provenance) |
| `kr.passport` | LEXICAL_ONLY | NONE | Next-generation M plus three decimal draws, one A-Z draw and four decimal draws. | [Source](kr.md#kr-passport-provenance) |
| `kr.postal_code` | LEXICAL_ONLY | NONE | One inclusive integer 1000..8999, left padded to 5 digits | [Source](kr.md#kr-postal-code-provenance) |
| `kr.rrn` | — | UNKNOWN | No issuer-qualified general test population. Legacy suffix allocation and control coverage remain open. | [Source](kr.md#kr-rrn-provenance) |
| `kw.postcode` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 54401 through 54409, rendered with %05d. | [Source](kw.md#kw-postcode-provenance) |
| `ky.postcode` | LEXICAL_ONLY | NONE | One inclusive draw from 0 through 99 formatted as `KY111%02d`. | [Source](ky.md#ky-postcode-provenance) |
| `kz.passport` | LEXICAL_ONLY | NONE | Illustrated fixed N plus eight ordered decimal draws. | [Source](kz.md#kz-passport-provenance) |
| `kz.postcode` | LEXICAL_ONLY | NONE | Fixed Z, then draws in this order: block 0–99 (padded to two digits), letter A–Z by index 0–25, digit 0–9, letter A–Z by index 0–25, digit 0–9. | [Source](kz.md#kz-postcode-provenance) |
| `la.passport` | LEXICAL_ONLY | UNKNOWN | Fixed P and seven decimal draws. | [Source](la.md#la-passport-provenance) |
| `la.postcode` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 1000 through 1006, rendered with %05d. | [Source](la.md#la-postcode-provenance) |
| `lb.passport` | LEXICAL_ONLY | UNKNOWN | Fixed LR and 7 independent decimal draws. | [Source](lb.md#lb-passport-provenance) |
| `lb.postcode` | LEXICAL_ONLY | NONE | LibanPost's published short code 1000. | [Source](lb.md#lb-postcode-qualification) |
| `lc.postcode` | LEXICAL_ONLY | NONE | One inclusive draw from 0 through 99 formatted as `LC041%02d`. | [Source](lc.md#lc-postcode-provenance) |
| `li.passport` | LEXICAL_ONLY | NONE | Fixed R plus 5 ordered decimal draws; lexical construction only. | [Source](li.md#li-passport-provenance) |
| `li.peid` | LEXICAL_ONLY | NONE | Inclusive 1,000,000–9,999,999 padded to 7 digits. This samples a positive, seven-digit serial. The register’s other printed widths, leading-zero alternatives and next actual assignment remain separate. The government confirms there is no checksum. | [Source](li.md#li-peid-provenance) |
| `lk.nic` | SOURCE_CONSTRAINED | UNKNOWN | Post-2016 twelve-position Sri Lankan NIC spelling, fixed 1985 and eight opaque decimal positions. | [Source](lk.md#lk-nic-provenance) |
| `lk.passport` | LEXICAL_ONLY | UNKNOWN | Fixed N and 7 decimal draws. | [Source](lk.md#lk-passport-provenance) |
| `lk.postcode` | LEXICAL_ONLY | NONE | One inclusive nextInt(0, 99999) draw, zero-padded to 5 digits. | [Source](lk.md#lk-postcode-provenance) |
| `lr.postcode` | LEXICAL_ONLY | NONE | One inclusive draw from 1000 through 1099 formatted as `%04d`. | [Source](lr.md#lr-postcode-provenance) |
| `ls.postcode` | LEXICAL_ONLY | NONE | One inclusive draw from 100 through 199 formatted as `%03d`. | [Source](ls.md#ls-postcode-provenance) |
| `lt.asmens_kodas` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Complete dates 1800..2099; sex/century leading 1..6; serial 001..999; two-pass control. | [Source](lt.md#lt-asmens-kodas-provenance) |
| `lt.passport` | LEXICAL_ONLY | NONE | Eight ordered decimal draws, preserving leading zeros. | [Source](lt.md#lt-passport-provenance) |
| `lt.pasto_kodas` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 0 through 99999, zero-padded to 5 digits. | [Source](lt.md#lt-pasto-kodas-provenance) |
| `lt.vat` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Twelve-digit form only: ten drawn sequence digits, PVM index 1, two-pass control. | [Source](lt.md#lt-vat-provenance) |
| `lu.code_postal` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 1000 through 9999, zero-padded to 4 digits. Generation uses nonzero leading digits. | [Source](lu.md#lu-code-postal-provenance) |
| `lu.legal_matricule` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Ordinary series with fixed legal form 24 SARL; year 0000..9999; serial 0001..9999. | [Source](lu.md#lu-legal-matricule-provenance) |
| `lu.matricule` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Complete Gregorian date 0001..9999; serial 000..999; independent Luhn and Verhoeff over same 11-digit base. | [Source](lu.md#lu-matricule-provenance) |
| `lu.passport` | SOURCE_CONSTRAINED | NONE | Seven ordered decimal draws in the explicitly documented historical ordinary seven-digit subset. | [Source](lu.md#lu-passport-provenance) |
| `lu.vat` | CONTROL_CONSTRAINED | ALL | Six decimal body digits + zero-padded body modulo 89, including 00. | [Source](lu.md#lu-vat-provenance) |
| `lv.passport` | LEXICAL_ONLY | NONE | Fixed LV, as printed in the attributed EC 2017 citizen SPECIMEN, followed by seven ordered decimal draws. | [Source](lv.md#lv-passport-qualification) |
| `lv.pasta_indekss` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 1000 through 1999, zero-padded to 4 digits. Prefix LV to the four digits. Domestic 1xxx subset. | [Source](lv.md#lv-pasta-indekss-provenance) |
| `lv.personas_kods` | SOURCE_CONSTRAINED | NONE | Modern post-2017 form 3[2-9] plus nine random digits. | [Source](lv.md#lv-personas-kods-provenance) |
| `lv.vat` | SOURCE_CONSTRAINED | NONE | Use the modern personal-code subset. Call the PersonasKods generator once and omit LV from the national value. | [Source](lv.md#lv-vat-provenance) |
| `ma.code_postal` | LEXICAL_ONLY | NONE | One inclusive nextInt(0, 99) draw formatted with 10%02d0. | [Source](ma.md#ma-code-postal-provenance) |
| `ma.ice` | SOURCE_CONSTRAINED | UNKNOWN | Nine enterprise digits, four establishment digits and two opaque control digits of a complete ICE. | [Source](ma.md#ma-ice-provenance) |
| `md.cod_postal` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 2000 through 2099, rendered with MD%04d. | [Source](md.md#md-cod-postal-provenance) |
| `md.idno` | SOURCE_CONSTRAINED | UNKNOWN | Historical legal-unit IDNO with index 1, year fragment 012, registering office 001, five sequence digits and one opaque K digit. | [Source](md.md#md-idno-provenance) |
| `md.passport` | LEXICAL_ONLY | NONE | Illustrated BP plus seven ordered decimal draws. | [Source](md.md#md-passport-provenance) |
| `me.jmbg` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Domestic historical JMBG for January 2009 and area 24 (Herceg Novi), using the lower sex/sequence partition and a single-digit MOD11 control. | [Source](me.md#me-jmbg-provenance) |
| `me.passport` | LEXICAL_ONLY | NONE | Fixed A plus 8 ordered decimal draws; lexical construction only. | [Source](me.md#me-passport-provenance) |
| `me.pib` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Seven zero-padded decimal registration positions and one ISO 7064 MOD 11,10 control under the rule effective 12 January 2026. | [Source](me.md#me-pib-provenance) |
| `me.postanski_broj` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 81000 through 81999, rendered with %05d. | [Source](me.md#me-postanski-broj-provenance) |
| `mg.code_postal` | LEXICAL_ONLY | NONE | One inclusive draw from 500 through 599 formatted as `%03d`. | [Source](mg.md#mg-code-postal-provenance) |
| `mk.edb` | SOURCE_CONSTRAINED | UNKNOWN | Thirteen-digit company EDB using the observed 403 prefix and ten opaque decimal positions. | [Source](mk.md#mk-edb-provenance) |
| `mk.jmbg` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Domestic historical JMBG for January 1985 and area 41, using the lower sex/sequence partition and a single-digit MOD11 control. | [Source](mk.md#mk-jmbg-provenance) |
| `mk.postenski_broj` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 1000 through 1099, rendered with %04d. | [Source](mk.md#mk-postenski-broj-provenance) |
| `mm.postcode` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 505001 through 505999, rendered with %07d. | [Source](mm.md#mm-postcode-provenance) |
| `mn.postcode` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 15000 through 15999, rendered with %05d. | [Source](mn.md#mn-postcode-provenance) |
| `ms.postcode` | LEXICAL_ONLY | NONE | One inclusive draw from 0 through 99 formatted as `MSR11%02d`. | [Source](ms.md#ms-postcode-provenance) |
| `mt.identity_card` | SOURCE_CONSTRAINED | NONE | Positive annual ordinal 00001..99999; M for 1900..1999/L for 2001..2099 registration year, no later than reference year. | [Source](mt.md#mt-identity-card-provenance) |
| `mt.passport` | LEXICAL_ONLY | UNKNOWN | 7 independent decimal draws. | [Source](mt.md#mt-passport-provenance) |
| `mt.postcode` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 1000 through 1999, rendered with ZTN%d. | [Source](mt.md#mt-postcode-provenance) |
| `mt.vat` | CONTROL_CONSTRAINED | ALL | One zero-padded six-digit body and the unique least congruent pair in 00–36. | [Source](mt.md#mt-vat-provenance) |
| `mu.nid` | LEXICAL_ONLY | UNKNOWN | Mauritian fourteen-place layout using initial A, a February 1984 day written DDMMYY, two location positions, four entry positions and an opaque uppercase alphanumeric check. | [Source](mu.md#mu-nid-provenance) |
| `mu.postcode` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 11000 through 11999, rendered with %05d. | [Source](mu.md#mu-postcode-provenance) |
| `mv.postcode` | LEXICAL_ONLY | NONE | One inclusive draw from 9000 through 9099 formatted as `%05d`. | [Source](mv.md#mv-postcode-provenance) |
| `mw.postcode` | LEXICAL_ONLY | NONE | One inclusive draw from 101100 through 101109 formatted as `%06d`. | [Source](mw.md#mw-postcode-provenance) |
| `mx.clabe` | CONTROL_CONSTRAINED | ALL | Seventeen independent decimal draws, then the CLABE control. Institution, plaza/product and account fields are opaque synthetic text; no allocation directory. | [Source](mx.md#mx-clabe-provenance) |
| `mx.codigo_postal` | LEXICAL_ONLY | NONE | One integer 1000..99999, padded to five. | [Source](mx.md#mx-codigo-postal-provenance) |
| `mx.curp` | SOURCE_CONSTRAINED | UNKNOWN | Pre-2000 February 1984 synthetic civil profile for the locally invented name Lina Vela Roca; M, DF, homonym slot 0 and opaque decimal ending. | [Source](mx.md#mx-curp-provenance) |
| `mx.passport` | LEXICAL_ONLY | NONE | Chosen fixed G plus eight ordered decimal draws within the corroborated modern receiving envelope. | [Source](mx.md#mx-passport-provenance) |
| `mx.rfc` | CONTROL_CONSTRAINED | ALL | Five historical corporate scenarios for the invented name LUNA COBRE SUR with incorporation on 15–19 October 2005. | [Source](mx.md#mx-rfc-provenance) |
| `my.nric` | SOURCE_CONSTRAINED | UNKNOWN | IRBM contemporary NRIC fields with a 1985 birth date, JPN Johor code 01 and four decimal suffix positions. No sex is declared. | [Source](my.md#my-nric-provenance) |
| `my.passport` | LEXICAL_ONLY | NONE | Fixed A followed by 8 decimal draws. | [Source](my.md#my-passport-provenance) |
| `my.poskod` | LEXICAL_ONLY | NONE | One inclusive integer 0..99999, left padded to 5 digits | [Source](my.md#my-poskod-provenance) |
| `mz.bi` | SOURCE_CONSTRAINED | UNKNOWN | Modern Mozambican BI with the observed province/district spelling 11/01, eight sequence digits and a lexical uppercase closing character. | [Source](mz.md#mz-bi-provenance) |
| `mz.cep` | LEXICAL_ONLY | NONE | One inclusive draw from 1 through 11 formatted as `0102%02d`. | [Source](mz.md#mz-cep-provenance) |
| `mz.nuit` | SOURCE_CONSTRAINED | UNKNOWN | Nine-place corporate NUIT with class digit 4 as observed in a 2018 Gazette notice, seven sequence digits and an opaque check. | [Source](mz.md#mz-nuit-provenance) |
| `na.postcode` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 10000 through 10034, rendered with %05d. | [Source](na.md#na-postcode-provenance) |
| `ne.code_postal` | LEXICAL_ONLY | NONE | One inclusive draw from 8000 through 8099 formatted as `%04d`. | [Source](ne.md#ne-code-postal-provenance) |
| `ng.jtb_tin` | LEXICAL_ONLY | UNKNOWN | Generate the ten-position historical Joint Tax Board registration field. Preserve leading zeros. The FIRS office suffix and January 2026 harmonised Tax ID use separate identifiers. | [Source](ng.md#ng-jtb-tin-provenance) |
| `ng.nin` | LEXICAL_ONLY | UNKNOWN | Generate eleven decimal positions as a local fixture for the NIMC enrolment field. The NIMC standard describes random positions. The library chooses the draw grouping and makes no demographic or biometric inference. | [Source](ng.md#ng-nin-provenance) |
| `ng.passport` | LEXICAL_ONLY | NONE | Fixed A followed by eight ordered decimal draws. | [Source](ng.md#ng-passport-provenance) |
| `ng.postcode` | LEXICAL_ONLY | NONE | One inclusive nextInt(320200, 320299) draw formatted with %06d. | [Source](ng.md#ng-postcode-provenance) |
| `ng.rc` | LEXICAL_ONLY | UNKNOWN | One draw from 0 through 9999999 padded to seven digits, the body width witnessed for company RC registrations. | [Source](ng.md#ng-rc-provenance) |
| `ng.tax_id` | — | UNKNOWN | Construction would require an independently established synthetic source record and allocation context. | [Source](ng.md#ng-tax-id-provenance) |
| `ni.codigo_postal` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 12000 through 12999, rendered with %05d. | [Source](ni.md#ni-codigo-postal-provenance) |
| `nl.brin` | SOURCE_CONSTRAINED | NONE | Selects only 06SS and 10SS, the two fictional schools in the SEM/Edu-K system's 2025–26 acceptance procedure. One portable draw, seed 42 selects 10SS. Fixed examples may repeat and do not imply DUO nonassignment. | [Source](nl.md#nl-brin-provenance) |
| `nl.bsn` | CONTROL_CONSTRAINED | ALL | Nine digits satisfying negative-final-weight elfproef; never all zero. | [Source](nl.md#nl-bsn-provenance) |
| `nl.kvk` | SOURCE_CONSTRAINED | NONE | Select one of seven fictitious KVK test registrations for NV, BV and stichting from the Chamber developer portal. | [Source](nl.md#nl-kvk-provenance) |
| `nl.onderwijsnummer` | CONTROL_CONSTRAINED | ALL | Seven padded body digits and a final body digit of zero if its residue is 5–10, or three if the residue is 0–4. The control equals the resulting residue minus five. | [Source](nl.md#nl-onderwijsnummer-provenance) |
| `nl.passport` | LEXICAL_ONLY | NONE | Fixed N, one non-O letter, six draws from non-O letters and digits 1..9, then one digit 1..9. | [Source](nl.md#nl-passport-provenance) |
| `nl.postcode` | LEXICAL_ONLY | NONE | Three draws for the numeric block, first letter and permitted final letter. | [Source](nl.md#nl-postcode-provenance) |
| `nl.rsin` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Seven complete fictitious RSINs published by KVK for its API test environment. | [Source](nl.md#nl-rsin-provenance) |
| `nl.vat` | CONTROL_CONSTRAINED | ALL | Use nine digits and B, then compute the canonical MOD 97,10 check digits (02–98) over the payload with the NL prefix. | [Source](nl.md#nl-btw-provenance) |
| `no.d_nummer` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Draw YY (00–99), a month (01–12) and a day valid in the year 2000 + YY. Add 40 to the day. Start at a random individual number and search 000–999 cyclically for a valid historical control pair. | [Source](no.md#no-d-nummer-provenance) |
| `no.fodselsnummer` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Draw YY (00–99), a month (01–12) and a day valid in the year 2000 + YY. Leave the day unchanged. Start at a random individual number and search 000–999 cyclically for a valid historical control pair. | [Source](no.md#no-fodselsnummer-provenance) |
| `no.kontonummer` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | SEB illustration prefix 1234, ordinary series 01–89 and four individual digits, followed by the decimal MOD11 control. For an unrepresentable residue, advance the final individual digit by one or change nine to eight. | [Source](no.md#no-kontonummer-provenance) |
| `no.organisasjonsnummer` | CONTROL_CONSTRAINED | ALL | Eight-digit body including leading zeros, selected from finite decimal-control candidates. | [Source](no.md#no-organisasjonsnummer-provenance) |
| `no.passport` | LEXICAL_ONLY | NONE | Illustrated historical CCC plus six ordered decimal draws. | [Source](no.md#no-passport-provenance) |
| `no.postnummer` | LEXICAL_ONLY | NONE | One inclusive draw 0–9999, zero-padded to four digits. | [Source](no.md#no-postnummer-provenance) |
| `no.vat` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Call the Organisasjonsnummer generator once with the same seed and reference time, then append MVA. | [Source](no.md#no-vat-provenance) |
| `np.nid` | LEXICAL_ONLY | UNKNOWN | Ten-place Nepali national identification number grouped as three, three, three and one for entry. | [Source](np.md#np-nid-provenance) |
| `np.postal_code` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 1010601 through 1010611, rendered with %07d. | [Source](np.md#np-postal-code-provenance) |
| `nr.postcode` | LEXICAL_ONLY | NONE | Always NRU68 for the ordinary addressing profile. | [Source](nr.md#nr-postcode-provenance) |
| `nu.postcode` | LEXICAL_ONLY | NONE | Always 9974. | [Source](nu.md#nu-postcode-provenance) |
| `nz.bank_account` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Bank 08, worked branch 6523, seven-digit algorithm D base and three-digit MICR suffix. IRD canonicalizes the four components to 2/4/8/4. | [Source](nz.md#nz-bank-account-provenance) |
| `nz.ird` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Select one of four IRD numbers designated for software testing in scenario 3.1. | [Source](nz.md#nz-ird-provenance) |
| `nz.passport` | LEXICAL_ONLY | NONE | Fixed EA followed by six decimal draws. | [Source](nz.md#nz-passport-provenance) |
| `nz.postcode` | LEXICAL_ONLY | NONE | One inclusive draw 0–9999, zero-padded to four digits. | [Source](nz.md#nz-postcode-provenance) |
| `om.passport` | — | UNKNOWN | The historical examples do not establish a constructive serial domain. | [Source](om.md#om-passport-provenance) |
| `om.postcode` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 100 through 199, rendered with %03d. | [Source](om.md#om-postcode-provenance) |
| `om.vatin` | LEXICAL_ONLY | UNKNOWN | Generate OM followed by ten digits for the July 2026 PINT-OM invoice field. National terminal-X values and the historical issuer control remain outside this numerical profile. | [Source](om.md#om-vatin-provenance) |
| `pe.ce` | LEXICAL_ONLY | UNKNOWN | Use nine numeric positions for the modern resident card number illustrated in the SBS guide. The eleven-position 2003 field, N-prefixed cards and separate CUE stay outside this profile. | [Source](pe.md#pe-ce-provenance) |
| `pe.cpn` | SOURCE_CONSTRAINED | NONE | Draw department 1..25 then three-digit remainder 0..899. Pad them to two and three digits respectively. | [Source](pe.md#pe-cpn-provenance) |
| `pe.cui` | LEXICAL_ONLY | NONE | Generate the eight decimal positions of the RENIEC CUI. The historical letter and later numeric card verifier are separate from the personal field and omitted. | [Source](pe.md#pe-cui-provenance) |
| `pe.passport` | LEXICAL_ONLY | NONE | Synthetic prefix 12 followed by seven decimal draws. | [Source](pe.md#pe-passport-provenance) |
| `pe.ruc` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Legal entity profile 20 plus eight zero-padded digits from a single integer draw and SUNAT control. | [Source](pe.md#pe-ruc-provenance) |
| `pg.postal_code` | LEXICAL_ONLY | NONE | One inclusive draw from 100 through 199 formatted as `%03d`. | [Source](pg.md#pg-postal-code-provenance) |
| `ph.passport` | LEXICAL_ONLY | NONE | Fixed P, seven ordered decimal draws, fixed A. | [Source](ph.md#ph-passport-provenance) |
| `ph.pcn` | LEXICAL_ONLY | NONE | Draw four four-digit decimal groups in order, preserving zeros. | [Source](ph.md#ph-pcn-provenance) |
| `ph.tin` | SOURCE_CONSTRAINED | UNKNOWN | 1991 BIR corporate TIN proper with prefix 0, seven sequence positions and an opaque check. | [Source](ph.md#ph-tin-provenance) |
| `ph.zip_code` | LEXICAL_ONLY | NONE | One integer 0..9999, padded to four. | [Source](ph.md#ph-zip-code-provenance) |
| `pk.cnic` | SOURCE_CONSTRAINED | UNKNOWN | Use the geographic field 12345 from the NADRA renewal illustration for the adult CNIC. Draw the seven-position family field and terminal 1–9 for the published 5–7–1 layout. The sample describes neither a particular family nor a holder’s sex or residence. | [Source](pk.md#pk-cnic-provenance) |
| `pk.ntn` | LEXICAL_ONLY | UNKNOWN | Generate the seven-digit company/AOP base of the FBR registration number. Preserve leading zeros. The separate reporting check and SBP alphanumeric route are outside this subset. | [Source](pk.md#pk-ntn-provenance) |
| `pk.passport` | LEXICAL_ONLY | NONE | Fixed AB followed by seven ordered decimal draws. | [Source](pk.md#pk-passport-provenance) |
| `pk.postcode` | LEXICAL_ONLY | NONE | One inclusive nextInt(0, 99999) draw, zero-padded to 5 digits. | [Source](pk.md#pk-postcode-provenance) |
| `pl.krs` | LEXICAL_ONLY | UNKNOWN | Two independent draws from 0 through 99999, each padded to five digits. Their concatenation spans the ten-position KRS spelling. | [Source](pl.md#pl-krs-provenance) |
| `pl.passport` | LEXICAL_ONLY | NONE | Two A-Z draws then seven decimal draws, including every possible final decimal digit. | [Source](pl.md#pl-passport-provenance) |
| `pl.pesel` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Use a complete date in 1800–2299 up to the reference day. Encode the century in the month, use a serial from 000 to 999 and apply sex parity. The default age range is 0–100. | [Source](pl.md#pl-pesel-provenance) |
| `pl.pna` | LEXICAL_ONLY | NONE | One zero-padded five-digit draw. | [Source](pl.md#pl-pna-provenance) |
| `pl.regon` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Draw eight digits and calculate the parent check digit. With localUnit=true, add four serial digits and a separate check digit for the full number. | [Source](pl.md#pl-regon-provenance) |
| `pl.vat` | CONTROL_CONSTRAINED | ALL | Draw a nine-digit NIP body and append a decimal check digit calculated with weighted modulo 11. | [Source](pl.md#pl-nip-vat-provenance) |
| `ps.postcode` | LEXICAL_ONLY | NONE | One inclusive draw from 0 through 9999 formatted as `P610%04d`. | [Source](ps.md#ps-postcode-provenance) |
| `pt.citizen_card` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Mirrored eight-digit civil body, civil control 0, version ZZ and AMA whole-document control. | [Source](pt.md#pt-citizen-card-provenance) |
| `pt.codigo_postal` | SOURCE_CONSTRAINED | NONE | One draw 1000000–9999999. | [Source](pt.md#pt-codigo-postal-provenance) |
| `pt.passport` | LEXICAL_ONLY | NONE | Two A-Z draws then six decimal draws, selecting the current two-letter representation. | [Source](pt.md#pt-passport-provenance) |
| `pt.vat` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Use an eight-digit NIF body with a nonzero first digit and append a check digit calculated with weighted modulo 11. | [Source](pt.md#pt-vat-provenance) |
| `py.cedula` | SOURCE_CONSTRAINED | UNKNOWN | Draw a positive seven-digit serial under the modern digit-only civil profile documented by the Policía Nacional. Duplicates with a letter and the taxpayer’s separate verifier stay outside the sample. | [Source](py.md#py-cedula-provenance) |
| `py.codigo_postal` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 0 through 179999, zero-padded to 6 digits. | [Source](py.md#py-codigo-postal-provenance) |
| `py.passport` | LEXICAL_ONLY | NONE | Paraguayan ordinary electronic A family observed in 2024, restricted to A0 followed by five decimal digits. | [Source](py.md#py-passport-provenance) |
| `py.ruc` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Numeric entity-series body 80000000–89999999 and its detached SET verifier. The object retains the canonical body and its checked-input corroboration. | [Source](py.md#py-ruc-provenance) |
| `qa.passport` | LEXICAL_ONLY | NONE | Fixed 00 followed by six decimal draws. | [Source](qa.md#qa-passport-provenance) |
| `ro.caen_rev2` | SOURCE_CONSTRAINED | NONE | All 615 national catalog members in ascending code order. | [Source](ro.md#ro-caen-classification) |
| `ro.caen_rev3` | SOURCE_CONSTRAINED | NONE | All 651 national catalog members in ascending code order. | [Source](ro.md#ro-caen-classification) |
| `ro.cnp` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Birth dates in 1800–2099 through the reference day, default ages 0–100. Explicit counties 47 and 48 allow births through 3 August 1979. Every date must parse back exactly. | [Source](ro.md#ro-cnp-provenance) |
| `ro.cod_postal` | LEXICAL_ONLY | NONE | Fixed 06 and one zero-padded four-digit draw. | [Source](ro.md#ro-cod-postal-provenance) |
| `ro.nif` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Use the fixed prefix 9000, draw eight digits and compute the D112 NIF check digit. | [Source](ro.md#ro-nif-and-district-codes) |
| `ro.onrc` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | National legal-entity register J in year 2025, a positive six-position sequence, county 00 and the terminal units control. | [Source](ro.md#ro-onrc-provenance) |
| `ro.passport` | LEXICAL_ONLY | NONE | Nine decimal positions only, supported by the DGP 2019 illustration and independently described numeric envelope. Library lexical sampling, not issuer allocation. | [Source](ro.md#ro-passport-qualification) |
| `ro.vat` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Variable nonzero-leading body of 1..9 digits plus ANAF control. | [Source](ro.md#ro-cif-vat-provenance) |
| `rs.jmbg` | CONTROL_CONSTRAINED | ALL | Domestic historical JMBG for January 1985 and Belgrade area 71, using the lower sex/sequence partition and a single-digit MOD11 control. | [Source](rs.md#rs-jmbg-provenance) |
| `rs.pak` | LEXICAL_ONLY | NONE | One inclusive nextInt(0, 999999) draw, zero-padded to 6 digits. | [Source](rs.md#rs-pak-provenance) |
| `rs.passport` | LEXICAL_ONLY | NONE | Nine ordered decimal draws. | [Source](rs.md#rs-passport-provenance) |
| `rs.pib` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | One eight-digit serial from 10000001 through 99999999 inclusive, followed by its MOD 11,10 digit. Nine-digit taxpayer route only. | [Source](rs.md#rs-pib-provenance) |
| `ru.inn` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Historical corporate office prefix 7702, five decimal serial positions and one organisation control digit. | [Source](ru.md#ru-inn-provenance) |
| `ru.ogrn` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Fixed 10377, one draw of serial 1–9999999 padded to seven digits, then control. | [Source](ru.md#ru-ogrn-provenance) |
| `ru.passport` | LEXICAL_ONLY | NONE | Illustrative fixed 62 plus seven ordered decimal draws; no required or allocated-series claim. | [Source](ru.md#ru-passport-provenance) |
| `ru.postcode` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 125000 through 125999, rendered with %06d. | [Source](ru.md#ru-postcode-provenance) |
| `sa.national_id` | SOURCE_CONSTRAINED | UNKNOWN | Saudi citizen prefix 1 with eight serial digits and an opaque final decimal control. | [Source](sa.md#sa-national-id-provenance) |
| `sa.passport` | LEXICAL_ONLY | UNKNOWN | Fixed G and six independent decimal draws. | [Source](sa.md#sa-passport-qualification) |
| `sa.postal_code` | LEXICAL_ONLY | NONE | One inclusive integer 10000..89999, left padded to 5 digits | [Source](sa.md#sa-postal-code-provenance) |
| `sc.tin` | LEXICAL_ONLY | UNKNOWN | Nine decimal places in the Seychelles Revenue Commission TIN entry field. | [Source](sc.md#sc-tin-provenance) |
| `sd.postcode` | LEXICAL_ONLY | NONE | One inclusive draw from 11100 through 11199 formatted as `%05d`. | [Source](sd.md#sd-postcode-provenance) |
| `se.orgnr` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Draw nine digits, limiting the third to 2–9, then append the issuer’s MOD 10 check digit. The generator uses no list of allocated group prefixes. | [Source](se.md#se-orgnr-provenance) |
| `se.passport` | LEXICAL_ONLY | NONE | Fixed XA followed by seven ordered decimal draws, following the official 2022 illustrative specimen. | [Source](se.md#se-passport-provenance) |
| `se.personnummer` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Use a complete date in 1800–2099 up to the reference day and a serial from 001 to 999 with the appropriate sex parity. Calculate Luhn on the nine digits after the century. The result has twelve digits. | [Source](se.md#se-personnummer-provenance) |
| `se.postnummer` | LEXICAL_ONLY | NONE | One draw 10000–98999. | [Source](se.md#se-postnummer-provenance) |
| `se.samordningsnummer` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Use a complete date in 1800–2099 up to the reference day. Add 60 to the day and choose a serial from 001 to 999 with the specified sex parity. Calculate Luhn on the nine digits after the century, including the adjusted day. The result has twelve digits. | [Source](se.md#se-samordningsnummer-provenance) |
| `se.vat` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Use a nine-digit organisation number body with a third digit from 2 to 9. Append the Luhn check digit and the fixed suffix 01. | [Source](se.md#se-vat-provenance) |
| `sg.fin` | — | UNKNOWN | The exact per-series letter domain and calculation remain unqualified for implementation. | [Source](sg.md#sg-fin-provenance) |
| `sg.nric` | — | UNKNOWN | The exact per-series letter domain and calculation remain unqualified for implementation. | [Source](sg.md#sg-nric-provenance) |
| `sg.passport` | LEXICAL_ONLY | NONE | Fixed E, seven decimal draws, then one A–Z draw. | [Source](sg.md#sg-passport-provenance) |
| `sg.postal_code` | LEXICAL_ONLY | NONE | One inclusive integer 0..999999, left padded to 6 digits | [Source](sg.md#sg-postal-code-provenance) |
| `sg.uen` | SOURCE_CONSTRAINED | UNKNOWN | ACRA’s nine-character business (ROB) form with eight decimal places and an opaque uppercase check letter. | [Source](sg.md#sg-uen-provenance) |
| `si.emso` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Use a complete date in 1900–2099 up to the reference day, register 50 and a serial in 000–499 for males or 500–999 for females. Calculate the modulo 11 complement. | [Source](si.md#si-emso-provenance) |
| `si.maticna` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Entity subset only: six 0..9 draws, discard remainder 0, append MOD11 control and unit 000. | [Source](si.md#si-maticna-provenance) |
| `si.passport` | LEXICAL_ONLY | NONE | Fixed PL plus seven ordered decimal draws in the independently witnessed 2026 lexical subset. | [Source](si.md#si-passport-provenance) |
| `si.postna_stevilka` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 1000 through 1999, zero-padded to 4 digits. Ljubljana zone 1 subset. | [Source](si.md#si-postna-stevilka-provenance) |
| `si.vat` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Use a seven-digit body with a nonzero first digit. In the modulo 11 calculation, a remainder of 1 gives a check digit of 0. Exclude bodies with a remainder of 0. | [Source](si.md#si-vat-provenance) |
| `sk.ico` | LEXICAL_ONLY | UNKNOWN | Ordinary eight-place RPO IČO with a seven-digit sequence and an opaque final digit. | [Source](sk.md#sk-ico-provenance) |
| `sk.passport` | LEXICAL_ONLY | NONE | Fixed B followed by seven ordered decimal draws. | [Source](sk.md#sk-passport-provenance) |
| `sk.psc` | SOURCE_CONSTRAINED | NONE | Fixed 0 routing zone followed by one inclusive draw 0–9999, zero-padded to four digits. | [Source](sk.md#sk-psc-provenance) |
| `sk.rc` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | CONDITIONAL | Use a complete date in 1854–2053 up to the reference day. Add 50 to the month for females. Use nine digits through 1953. From 1954, use ten digits divisible as a whole by 11. | [Source](sk.md#sk-rc-provenance) |
| `sk.vat` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Use the November 2020 subset with a nonzero first digit and 2, 3, 4, 7, 8 or 9 as the third digit. The whole number must be divisible by 11. | [Source](sk.md#sk-vat-provenance) |
| `sm.coe` | SOURCE_CONSTRAINED | NONE | Choose the two Finance Secretariat and HUB-SM formatting examples as SM00123 or SM01234. | [Source](sm.md#sm-coe-provenance) |
| `sm.passport` | LEXICAL_ONLY | NONE | Fixed O plus one integer draw in 100001..999999. | [Source](sm.md#sm-passport-provenance) |
| `sn.code_postal` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 12500 through 12599, rendered with %05d. | [Source](sn.md#sn-code-postal-provenance) |
| `sn.ninea` | SOURCE_CONSTRAINED | UNKNOWN | Nine-place NINEA under the 2012 edition, with eight decimal body positions and a lexical key. | [Source](sn.md#sn-ninea-provenance) |
| `sn.passport` | LEXICAL_ONLY | UNKNOWN | 6 decimal draws. | [Source](sn.md#sn-passport-provenance) |
| `sv.codigo_postal` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 1100 through 1199, rendered with %04d. | [Source](sv.md#sv-codigo-postal-provenance) |
| `sv.nit` | SOURCE_CONSTRAINED | UNKNOWN | Salvadoran fourteen-place DGII non-DUI profile with illustrated place 0614, February 2004 DDMMYY, three sequence digits and an opaque verifier. | [Source](sv.md#sv-nit-provenance) |
| `sv.passport` | LEXICAL_ONLY | UNKNOWN | Fixed A and 8 independent decimal draws. | [Source](sv.md#sv-passport-provenance) |
| `sz.postcode` | LEXICAL_ONLY | NONE | One inclusive draw from 100 through 125 formatted as `H%03d`. | [Source](sz.md#sz-postcode-provenance) |
| `th.moa` | CONTROL_CONSTRAINED | CONDITIONAL | Provisional B.E. 2547 (2004) private-company memorandum under the DBD predecessor notice, using office fields 10/83, class 4, positive four-place ordinal and provisional zero. | [Source](th.md#th-moa-provenance) |
| `th.passport` | LEXICAL_ONLY | NONE | Fixed AA followed by 7 decimal draws. | [Source](th.md#th-passport-provenance) |
| `th.pin` | SOURCE_CONSTRAINED | UNKNOWN | Thai citizen category 1 and registry-office spelling 1001, five and two variable positions and an opaque closing check. | [Source](th.md#th-pin-provenance) |
| `th.postcode` | LEXICAL_ONLY | NONE | One inclusive nextInt(10000, 99999) draw, zero-padded to 5 digits. | [Source](th.md#th-postcode-provenance) |
| `tj.passport` | LEXICAL_ONLY | UNKNOWN | 9 independent decimal draws. | [Source](tj.md#tj-passport-provenance) |
| `tj.postcode` | LEXICAL_ONLY | NONE | One inclusive draw from 734000 through 734099 formatted as `%06d`. | [Source](tj.md#tj-postcode-provenance) |
| `tl.codigo_postal` | LEXICAL_ONLY | NONE | One inclusive draw from 0 through 99 formatted as `TL100%02d`. | [Source](tl.md#tl-codigo-postal-provenance) |
| `tm.postcode` | LEXICAL_ONLY | NONE | One inclusive draw from 744000 through 744099 formatted as `%06d`. | [Source](tm.md#tm-postcode-provenance) |
| `tn.code_postal` | LEXICAL_ONLY | NONE | One inclusive nextInt(1000, 1099) draw formatted with %04d. | [Source](tn.md#tn-code-postal-provenance) |
| `tn.mf` | LEXICAL_ONLY | UNKNOWN | Short Tunisian matricule fiscal with a seven-place decimal body and an opaque uppercase fiscal key. | [Source](tn.md#tn-mf-provenance) |
| `tn.passport` | LEXICAL_ONLY | UNKNOWN | Fixed Y and 6 decimal draws. | [Source](tn.md#tn-passport-provenance) |
| `tr.mersis` | SOURCE_CONSTRAINED | UNKNOWN | One generated VKN between a leading 0 and suffix 00001, as observed for limited companies. | [Source](tr.md#tr-mersis-provenance) |
| `tr.passport` | LEXICAL_ONLY | NONE | Use U followed by eight independently drawn digits. The parser accepts other uppercase letters. The generator does not check whether U has been allocated or reserved. | [Source](tr.md#tr-passport-provenance) |
| `tr.posta_kodu` | LEXICAL_ONLY | NONE | One integer 6000..6999, padded to five. | [Source](tr.md#tr-posta-kodu-provenance) |
| `tr.tckimlik` | CONTROL_CONSTRAINED | ALL | One body in 300000000–399999999, parity-compatible tenth digit and even units-sum terminal digit. | [Source](tr.md#tr-tckimlik-provenance) |
| `tr.vkn` | SOURCE_CONSTRAINED | UNKNOWN | Three-place Turkish VKN group 001–999, six decimal sequence positions and an opaque final check. | [Source](tr.md#tr-vkn-provenance) |
| `tt.bir` | SOURCE_CONSTRAINED | NONE | Seven-digit BIR payroll route with its significant three-zero left padding. | [Source](tt.md#tt-bir-provenance) |
| `tt.passport` | LEXICAL_ONLY | UNKNOWN | TA + six decimal draws | [Source](tt.md#tt-passport-provenance) |
| `tt.postal_code` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 120100 through 120199, rendered with %06d. | [Source](tt.md#tt-postal-code-provenance) |
| `tv.postcode` | LEXICAL_ONLY | NONE | The TUV1 series illustrated for Funafuti. | [Source](tv.md#tv-postcode-provenance) |
| `tw.natid` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Use B12, one six-digit serial draw and the ordinary control. | [Source](tw.md#tw-natid-provenance) |
| `tw.passport` | LEXICAL_ONLY | NONE | Fixed 3 followed by eight decimal draws. | [Source](tw.md#tw-passport-provenance) |
| `tw.tax_code` | SOURCE_CONSTRAINED | NONE | MOF mainland-area self-composed field 9 followed by YYMMDD from 1985. The passport-name branch and actual taxpayer eligibility are outside generation. | [Source](tw.md#tw-tax-code-provenance) |
| `tw.ubn` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | One seven-position body draw from 100000 through 9999999, padded to seven digits, then smallest ordinary-branch control. | [Source](tw.md#tw-ubn-provenance) |
| `tw.ui` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Use the modern A90 prefix with six serial digits and the standard control. | [Source](tw.md#tw-ui-provenance) |
| `tw.zip_code` | LEXICAL_ONLY | NONE | One inclusive integer 100000..999999, left padded to 6 digits | [Source](tw.md#tw-zip-code-provenance) |
| `tz.nin` | SOURCE_CONSTRAINED | UNKNOWN | February 1984 date, then Msasani postcode 14111, five sequence positions and two terminal digits. The library chooses the postcode position. | [Source](tz.md#tz-nin-provenance) |
| `tz.passport` | LEXICAL_ONLY | UNKNOWN | TZZ + six decimal draws | [Source](tz.md#tz-passport-provenance) |
| `tz.postcode` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 11101 through 11199, rendered with %05d. | [Source](tz.md#tz-postcode-provenance) |
| `ua.edrpou` | LEXICAL_ONLY | UNKNOWN | Eight decimal positions in the Ukrainian legal-entity EDRPOU field, preserving initial zeroes. | [Source](ua.md#ua-edrpou-provenance) |
| `ua.passport` | LEXICAL_ONLY | NONE | Illustrative GR plus six ordered decimal draws. | [Source](ua.md#ua-passport-provenance) |
| `ua.postcode` | LEXICAL_ONLY | NONE | One inclusive nextInt(0, 99999) draw, zero-padded to 5 digits. | [Source](ua.md#ua-postcode-provenance) |
| `ua.rntrc` | SOURCE_CONSTRAINED | UNKNOWN | Ukrainian tax-card registration number with five birth-day-register positions, four account-card positions and an opaque decimal check. | [Source](ua.md#ua-rntrc-provenance) |
| `ug.passport` | LEXICAL_ONLY | UNKNOWN | Fixed A and 8 independent decimal draws. | [Source](ug.md#ug-passport-qualification) |
| `ug.postcode` | LEXICAL_ONLY | NONE | One inclusive uniform draw from 10000 through 10034, rendered with %05d. | [Source](ug.md#ug-postcode-provenance) |
| `us.atin` | SOURCE_CONSTRAINED | NONE | Use an area number in 900–999, group 93 and a serial in 0001–9999. | [Source](us.md#us-atin-provenance) |
| `us.cage` | LEXICAL_ONLY | UNKNOWN | Two decimal endpoints enclosing three characters from 0123456789ABCDEFGHJKLMNPQRSTUVWXYZ. Domestic CAGE profile. | [Source](us.md#us-cage-provenance) |
| `us.ein` | SOURCE_CONSTRAINED | NONE | Use prefix 20, a first serial digit in 1–5 or 8–9 and six further digits. | [Source](us.md#us-ein-provenance) |
| `us.itin` | SOURCE_CONSTRAINED | NONE | Use an area number in 900–999, a group in 50–65, 70–88, 90–92 or 94–99 and a serial in 0001–9999. | [Source](us.md#us-itin-provenance) |
| `us.mbi` | SOURCE_CONSTRAINED | NONE | Select one of two complete production-format CMS example MBIs. | [Source](us.md#us-mbi-provenance) |
| `us.naics_2022` | SOURCE_CONSTRAINED | NONE | All 1,012 national catalog members in ascending code order. | [Source](us.md#us-naics-2022) |
| `us.npi` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Four complete practitioner NPIs in the CMS DPC test bundle. | [Source](us.md#us-npi-provenance) |
| `us.passport` | LEXICAL_ONLY | NONE | Modern Next Generation book shape only: one A-Z draw followed by eight sequential decimal draws. Historical parser families are not generated. | [Source](us.md#us-passport-provenance) |
| `us.ptin` | LEXICAL_ONLY | UNKNOWN | Generate P and eight padded digits under IRS Publication 5378. As a library choice, omit the two all-zero and all-nine serials used as sentinels in return processing. This exercises preparer field formatting and grants no authority to prepare returns. | [Source](us.md#us-ptin-provenance) |
| `us.rtn` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | One ordinary prefix 01..12 draw, one six-digit tail 000000..999999 draw, then the decimal control; no lookup or retries. | [Source](us.md#us-rtn-provenance) |
| `us.ssn` | SOURCE_CONSTRAINED | NONE | Use an area number in 001–665 or 667–899, a group in 01–99 and a serial in 0001–9999. | [Source](us.md#us-ssn-provenance) |
| `us.uei` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Eleven GSA alphabet draws, then the decimal control. Position one excludes zero and position five is a letter. A letter there prevents a nine-digit run through the control and rules out the domestic CAGE numeric endpoint. Further allocation exclusions remain unknown. | [Source](us.md#us-uei-provenance) |
| `us.zip_code` | LEXICAL_ONLY | NONE | One variant draw, one five-digit draw and an additional four-digit draw for ZIP+4. | [Source](us.md#us-zip-code-provenance) |
| `uy.cedula` | CONTROL_CONSTRAINED | ALL | Positive seven-digit serial 1000000–9999999 plus its decimal cédula control. | [Source](uy.md#uy-cedula-provenance) |
| `uy.codigo_postal` | LEXICAL_ONLY | NONE | One inclusive nextInt(11000, 11999) draw formatted with %05d. | [Source](uy.md#uy-codigo-postal-provenance) |
| `uy.nie` | SOURCE_CONSTRAINED | UNKNOWN | Uruguayan foreign-individual tax NIE with initial 9, seven variable decimal positions and an opaque verifier. | [Source](uy.md#uy-nie-provenance) |
| `uy.passport` | LEXICAL_ONLY | UNKNOWN | D + six decimal draws | [Source](uy.md#uy-passport-provenance) |
| `uy.rut` | SOURCE_CONSTRAINED | UNKNOWN | Nationwide post-October-2024 RUT with prefix 22, six sequence digits, constant 001 and a lexical decimal verifier. | [Source](uy.md#uy-rut-provenance) |
| `uz.passport` | LEXICAL_ONLY | NONE | Illustrated historical AA plus seven ordered decimal draws. | [Source](uz.md#uz-passport-provenance) |
| `uz.postcode` | LEXICAL_ONLY | NONE | One inclusive nextInt(110000, 239999) draw, zero-padded to 6 digits. Regional branch subset. | [Source](uz.md#uz-postcode-provenance) |
| `vc.postcode` | LEXICAL_ONLY | NONE | One inclusive draw from 0 through 99 formatted as `VC01%02d`. | [Source](vc.md#vc-postcode-provenance) |
| `ve.passport` | LEXICAL_ONLY | UNKNOWN | Fixed 0 and 8 independent decimal draws. | [Source](ve.md#ve-passport-provenance) |
| `ve.rif` | SOURCE_CONSTRAINED | UNKNOWN | J-class Venezuelan legal-entity RIF with eight decimal body positions and an opaque decimal control. | [Source](ve.md#ve-rif-provenance) |
| `ve.zona_postal` | LEXICAL_ONLY | NONE | One inclusive nextInt(1000, 1099) draw formatted with %04d. | [Source](ve.md#ve-zona-postal-provenance) |
| `vg.postcode` | LEXICAL_ONLY | NONE | One inclusive draw from 0 through 99 formatted as `VG11%02d`. | [Source](vg.md#vg-postcode-provenance) |
| `vn.mst` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Historical prefix 01 and one six-digit draw in 000001–999999. Append a seventh serial digit of 0, or 1 if the original residue is zero. | [Source](vn.md#vn-mst-provenance) |
| `vn.passport` | LEXICAL_ONLY | NONE | Fixed P followed by eight decimal draws. | [Source](vn.md#vn-passport-provenance) |
| `vn.postal_code` | LEXICAL_ONLY | NONE | One inclusive nextInt(0, 99999) draw, zero-padded to 5 digits. | [Source](vn.md#vn-postal-code-provenance) |
| `ws.passport` | LEXICAL_ONLY | UNKNOWN | Fixed T and one integer draw from 161001 through 171000. | [Source](ws.md#ws-passport-provenance) |
| `ws.postcode` | LEXICAL_ONLY | NONE | One inclusive draw from 0 through 99 formatted as `WS11%02d`. | [Source](ws.md#ws-postcode-provenance) |
| `xk.passport` | LEXICAL_ONLY | UNKNOWN | Fixed P and 8 independent decimal draws. | [Source](xk.md#xk-passport-qualification) |
| `xk.postcode` | LEXICAL_ONLY | NONE | Four Kosovo Post office examples: 10010, 20010, 50010 and 70050. | [Source](xk.md#xk-postcode-provenance) |
| `ye.passport` | LEXICAL_ONLY | UNKNOWN | Eight independent decimal draws. | [Source](ye.md#ye-passport-provenance) |
| `za.enterprise_registration_number` | LEXICAL_ONLY | UNKNOWN | 2005, a six-digit zero-padded sequence from 0 through 999999, and type 06. The fixed fields occur together in the CIPC iXBRL guide. | [Source](za.md#za-enterprise-registration-number-provenance) |
| `za.idnr` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | SARS Appendix L form with a nonfuture date projected to YYMMDD, four sex/sequence positions, citizenship field 0, index 8 and Luhn control. | [Source](za.md#za-idnr-provenance) |
| `za.passport` | LEXICAL_ONLY | NONE | Fixed A0 followed by seven decimal draws. | [Source](za.md#za-passport-provenance) |
| `za.postcode` | LEXICAL_ONLY | NONE | One integer 0..9999, padded to four. | [Source](za.md#za-postcode-provenance) |
| `za.tin` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Zero prefix, eight additional decimal body positions and the SARS Appendix D check digit. | [Source](za.md#za-tin-provenance) |
| `za.vat` | SOURCE_CONSTRAINED + CONTROL_CONSTRAINED | ALL | Modern SARS vendor prefix 4, eight zero-padded body positions and the decimal Luhn control. | [Source](za.md#za-vat-provenance) |
| `zm.passport` | LEXICAL_ONLY | UNKNOWN | Fixed ZN and 6 decimal draws. | [Source](zm.md#zm-passport-provenance) |

<!-- END GENERATED: faker quality -->
