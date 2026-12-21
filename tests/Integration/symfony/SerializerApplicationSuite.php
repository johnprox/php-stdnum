<?php

declare(strict_types=1);

/*
 * SPDX-License-Identifier: MIT
 */

namespace Stdnum\Tests\Integration\SymfonyApplication;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use Stdnum\Integration\IdentifierCodec;
use Stdnum\Registry\Registry;
use Stdnum\RO\Cnp\Cnp;
use Stdnum\Symfony\Serializer\IdentifierNormalizer;
use Stdnum\Symfony\Serializer\IdentifierSerializationException;
use Stdnum\Symfony\Serializer\SerializationConfigurationException;
use Stdnum\Tests\Integration\Fixtures\IdentifierSamples;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Symfony\Component\Serializer\SerializerInterface;

final class SerializerApplicationSuite extends TestCase
{
    public function testZeroThroughExactNullableTypedSerializerDto(): void
    {
        $value = \Stdnum\NO\Vat::parse('NO 000 000 019 MVA (VAT)');
        self::assertSame('000000019MVA', $value->compact());
        $kernel = new Kernel(serializer: true);
        try {
            $kernel->boot();
            $serializer = $kernel->getContainer()->get('stdnum_test.serializer');
            $dto = new RegisteredIdentifiers();
            self::assertCount(count(\Stdnum\Registry\Registry::all()), (new \ReflectionClass($dto))->getProperties());
            self::assertNull($dto->no_vat);
            $dto->no_vat = $value;
            $json = $serializer->serialize($dto, 'json', ['stdnum_representation' => 'canonical']);
            $decoded = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
            self::assertCount(count(\Stdnum\Registry\Registry::all()), $decoded);
            self::assertSame('000000019MVA', $decoded['no_vat']);
            $restored = $serializer->deserialize($json, RegisteredIdentifiers::class, 'json', ['stdnum_representation' => 'canonical']);
            self::assertSame(\Stdnum\NO\Vat::class, $restored->no_vat::class);
            self::assertSame('000000019MVA', $restored->no_vat->compact());
            self::assertSame('0*******9MVA', json_decode($serializer->serialize($dto, 'json', ['stdnum_representation' => 'masked']), true, flags: JSON_THROW_ON_ERROR)['no_vat']);
            $dto->no_vat = null;
            $null = $serializer->deserialize($serializer->serialize($dto, 'json'), RegisteredIdentifiers::class, 'json');
            self::assertNull($null->no_vat);
        } finally {
            $kernel->shutdown();
        }
    }

    public function testSensitiveIdentifierDtosMaskOnRequestAndKeepExplicitCanonicalText(): void
    {
        $kernel = new Kernel(serializer: true);
        try {
            $kernel->boot();
            $serializer = $kernel->getContainer()->get('stdnum_test.serializer');
            foreach ([
                ['ee_passport', \Stdnum\EE\Passport::class, 'KG0000000', 'KG000000X'],
                ['se_passport', \Stdnum\SE\Passport::class, '00000000', '0000000<'],
                ['se_passport', \Stdnum\SE\Passport::class, 'XA0000001', 'XA000000<'],
                ['dk_passport', \Stdnum\DK\Passport::class, '000123456', '00012345X'],
                ['gr_passport', \Stdnum\GR\Passport::class, 'AA0000000', 'AA000000X'],
                ['at_passport', \Stdnum\AT\Passport::class, 'A0000000', 'A000000X'],
                ['at_passport', \Stdnum\AT\Passport::class, 'A00000000', 'A0000000X'],
                ['at_passport', \Stdnum\AT\Passport::class, 'AP0000000', 'AP000000X'],
                ['hu_passport', \Stdnum\HU\Passport::class, 'AA0000000', 'AA000000X'],
                ['hu_passport', \Stdnum\HU\Passport::class, 'AA000000', 'AA00000X'],
                ['lu_passport', \Stdnum\LU\Passport::class, 'A00000', 'A0000X'],
                ['lu_passport', \Stdnum\LU\Passport::class, '0000000', '000000X'],
                ['si_passport', \Stdnum\SI\Passport::class, 'PB0000000', 'PB000000X'],
                ['si_passport', \Stdnum\SI\Passport::class, 'PL0000000', 'PL000000X'],
                ['bg_passport', \Stdnum\BG\Passport::class, '000123456', '00012345X'],
                ['hr_passport', \Stdnum\HR\Passport::class, '007007007', '00700700X'],
                ['cz_passport', \Stdnum\CZ\Passport::class, '0012345', '001234X'],
                ['cz_passport', \Stdnum\CZ\Passport::class, '10000000', '1000000X'],
                ['sk_passport', \Stdnum\SK\Passport::class, 'B0000000', 'B000000X'],
                ['lv_passport', \Stdnum\LV\Passport::class, 'LV0000000', 'LV000000X'],
                ['li_passport', \Stdnum\LI\Passport::class, 'R00536', 'R0053X'],
                ['al_passport', \Stdnum\AL\Passport::class, 'XB0003311', 'XB000331X'],
                ['ba_passport', \Stdnum\BA\Passport::class, 'W0012345', 'W001234X'],
                ['me_passport', \Stdnum\ME\Passport::class, 'A00123456', 'A0012345<'],
                ['by_passport', \Stdnum\BY\Passport::class, 'AA0000001', 'AA000000X'],
                ['ru_passport', \Stdnum\RU\Passport::class, '621234567', '62123456X'],
                ['tr_passport', \Stdnum\TR\Passport::class, 'U00123456', 'U0012345X'],
                ['ge_passport', \Stdnum\GE\Passport::class, '25AA12345', '25AA1234X'],
                ['ad_passport', \Stdnum\AD\Passport::class, 'PP0000001', 'PP000000X'],
                ['sm_passport', \Stdnum\SM\Passport::class, 'O100001', '0100001'],
                ['am_passport', \Stdnum\AM\Passport::class, 'AA0200001', 'AA020000X'],
                ['in_passport', \Stdnum\IN\Passport::class, 'A0000001', 'A000000X'],
                ['cn_passport', \Stdnum\CN\Passport::class, 'EA0000000', 'EA000000X'],
                ['mx_passport', \Stdnum\MX\Passport::class, 'G00000001', 'G0000000X'],
                ['kr_passport', \Stdnum\KR\Passport::class, 'M000A0000', 'M000A000X'],
                ['ph_passport', \Stdnum\PH\Passport::class, 'P0000001A', 'P00000010'],
                ['pk_passport', \Stdnum\PK\Passport::class, 'AB0000001', 'AB000000X'],
                ['ar_passport', \Stdnum\AR\Passport::class, 'AAL000001', 'AAL00001X'],
                ['vn_passport', \Stdnum\VN\Passport::class, 'P00000001', 'P0000000X'],
                ['co_passport', \Stdnum\CO\Passport::class, 'AV000001', 'AV00000A'],
                ['sg_passport', \Stdnum\SG\Passport::class, 'E0012345A', 'E00123450'],
                ['nz_passport', \Stdnum\NZ\Passport::class, 'EA001234', 'EA00123A'],
                ['tw_passport', \Stdnum\TW\Passport::class, '300123456', '30012345A'],
                ['cl_passport', \Stdnum\CL\Passport::class, 'P00123456', 'P0012345A'],
                ['ir_passport', \Stdnum\IR\Passport::class, 'S00123456', 'S0012345A'],
                ['pe_passport', \Stdnum\PE\Passport::class, '000123456', '00012345A'],
                ['in_aadhaar', \Stdnum\IN\Aadhaar::class, '999941057058', '99994105705!'],
                ['id_nik', \Stdnum\ID\Nik::class, '3276055708900001', '327605570890000!'],
                ['mx_curp', \Stdnum\MX\Curp::class, 'AAPR630321HDFLRC09', 'AAPR630321HDFLRC0!'],
                ['pk_cnic', \Stdnum\PK\Cnic::class, '1234512345670', '123451234567!'],
                ['kr_rrn', \Stdnum\KR\Rrn::class, '1406153001434', '140615300143!'],
                ['za_idnr', \Stdnum\ZA\Idnr::class, '8001015009087', '800101500908!'],
                ['my_nric', \Stdnum\MY\Nric::class, '000229000000', '00022900000!'],
                ['hk_hkid', \Stdnum\HK\Hkid::class, 'D8993366', 'D899336!'],
                ['id_npwp', \Stdnum\ID\Npwp::class, '123456789072000', '12345678907200!'],
                ['jp_individual_number', \Stdnum\JP\IndividualNumber::class, '123456789018', '12345678901!'],
                ['ng_nin', \Stdnum\NG\Nin::class, '00000000001', '0000000000X'],
                ['bd_nid', \Stdnum\BD\Nid::class, '0123405678901', '012340567890X'],
                ['th_pin', \Stdnum\TH\Pin::class, '1100101245299', '110010124529!'],
                ['vn_mst', \Stdnum\VN\Mst::class, '0100047516', '010004751X'],
                ['pe_ruc', \Stdnum\PE\Ruc::class, '20100066603', '2010006660!'],
                ['pk_ntn', \Stdnum\PK\Ntn::class, '0123456', '01234@6'],
                ['co_nit', \Stdnum\CO\Nit::class, '860324218', '86032421!'],
                ['il_idnr', \Stdnum\IL\Idnr::class, '000000018', '00000001!'],
                ['lk_nic', \Stdnum\LK\Nic::class, '000010001V', '000010001!'],
                ['tw_natid', \Stdnum\TW\Natid::class, 'A100000001', 'A10000000!'],
                ['uy_cedula', \Stdnum\UY\Cedula::class, '10000008', '1000000!'],
                ['is_kennitala', \Stdnum\IS\Kennitala::class, '0209804299', '020980429!'],
                ['ke_pin', \Stdnum\KE\Pin::class, 'A123456789Z', 'A123456789!'],
                ['nz_ird', \Stdnum\NZ\Ird::class, '049091850', '04909185!'],
                ['ph_tin', \Stdnum\PH\Tin::class, '123456789', '12345678!'],
                ['za_tin', \Stdnum\ZA\Tin::class, '1802042844', '180204284!'],
                ['ng_tax_id', \Stdnum\NG\TaxId::class, '2511444152270', '251144415227!'],
                ['cn_ric', \Stdnum\CN\Ric::class, '000000200002290002', '00000020000229000!'],
                ['gb_nhs', \Stdnum\GB\Nhs::class, '9694116422', '969411642!'],
                ['tw_ui', \Stdnum\TW\Ui::class, 'A900000016', 'A90000001!'],
                ['de_svnr', \Stdnum\DE\Svnr::class, '13010180A009', '13010180A00!'],
                ['es_nss', \Stdnum\ES\Nss::class, '010000000099', '01000000009!'],
                ['jp_corporate_number', \Stdnum\JP\CorporateNumber::class, '8700110005901', '870011000590!'],
                ['de_steuernummer', \Stdnum\DE\Steuernummer::class, '2866081508156', '286608150815!'],
                ['global_eic', \Stdnum\Global\Eic::class, '11XRWENET12345-2', '11XRWENET12345-!'],
                ['eu_excise', \Stdnum\EU\Excise::class, 'DK31175143300', 'DK3117514330!'],
                ['ae_emirates_id', \Stdnum\AE\EmiratesId::class, '784000000000000', '78400000000000X'],
                ['sa_national_id', \Stdnum\SA\NationalId::class, '1000000000', '2000000000', 'invalid_component'],
                ['eg_national_id', \Stdnum\EG\NationalId::class, '00000000000000', '0000000000000X'],
                ['sg_nric', \Stdnum\SG\Nric::class, 'S0000000Q', 'F0000000Q'],
                ['sg_fin', \Stdnum\SG\Fin::class, 'G0000000Q', 'S0000000Q'],
                ['br_nis', \Stdnum\BR\Nis::class, '00123456789', '001.23456.78-'],
                ['in_tan', \Stdnum\IN\Tan::class, 'MUMN12345A', 'MUMN12X45A'],
                ['global_vin', \Stdnum\Global\Vin::class, '1CPH423GA4G102745', '1CPH423GI4G102745'],
                ['global_iccid', \Stdnum\Global\Iccid::class, '8947010000123456784', '8947010000123456785', 'invalid_checksum'],
                ['global_imsi', \Stdnum\Global\Imsi::class, '001010123456789', '00101012345678X'],
                ['es_referencia_catastral', \Stdnum\ES\ReferenciaCatastral::class, '0000000AB0000Z0000WX', '0000000AB0000Z0000W3', 'invalid_component'],
                ['global_eui48', \Stdnum\Global\Eui48::class, '00005E0053FF', '02005E0053FF', 'invalid_component'],
                ['us_npi', \Stdnum\US\Npi::class, '1234567893', '1234567894', 'invalid_checksum'],
                ['pt_citizen_card', \Stdnum\PT\CitizenCard::class, '000000000ZZ4', '00000000 0 ZZ5', 'invalid_checksum'],
                ['es_cups', \Stdnum\ES\Cups::class, 'ES0987543210987654ZF', 'XX0987543210987654ZF'],
                ['nz_bank_account', \Stdnum\NZ\BankAccount::class, '010902000683890000', '01/0902/0068389/00'],
                ['no_kontonummer', \Stdnum\NO\Kontonummer::class, '12341056789', '1234-10-56789'],
                ['de_w_idnr', \Stdnum\DE\WIdNr::class, 'DE12345678900001', 'D!123456789-00001', 'invalid_format'],
                ['nl_rsin', \Stdnum\NL\Rsin::class, '001212126', '001212125', 'invalid_checksum'],
                ['tr_mersis', \Stdnum\TR\Mersis::class, '0123456789000007', '012345678900000X', 'invalid_format'],
                ['us_cage', \Stdnum\US\Cage::class, '0Q9Z0', '0Q9ZA', 'invalid_format'],
                ['ng_rc', \Stdnum\NG\Rc::class, '0000049', 'BN0000049', 'invalid_format'],
                ['za_enterprise_registration_number', \Stdnum\ZA\EnterpriseRegistrationNumber::class, '200500001907', '2005/000019-07', 'invalid_format'],
                ['global_sepa_creditor_identifier', \Stdnum\Global\SepaCreditorIdentifier::class, 'DE98X0Y09999999999', 'DE97X0Y09999999999', 'invalid_checksum'],
                ['global_eid', \Stdnum\Global\Eid::class, '89049032123451234512345678901235', '89049032123451234512345678901236', 'invalid_checksum'],
                ['us_uei', \Stdnum\US\Uei::class, 'N9JAWEY8SJD5', 'N9JAWEY8SJD4', 'invalid_checksum'],
                ['in_udyam', \Stdnum\IN\Udyam::class, 'UDYAMZZ010000042', 'UDYAM-Z1-01-0000042'],
                ['in_llpin', \Stdnum\IN\Llpin::class, 'ZZX0004', 'ZZ1-0004'],
                ['ma_ice', \Stdnum\MA\Ice::class, '000000001000001', '00000000100000A'],
                ['ec_ruc', \Stdnum\EC\Ruc::class, '0090000000001', '0090000000002', 'invalid_component'],
                ['uy_rut', \Stdnum\UY\Rut::class, '010000000010', '010000000020', 'invalid_component'],
                ['gh_organisational_tin', \Stdnum\GH\OrganisationalTin::class, 'V0200000000', 'P0000000000', 'invalid_component'],
                ['cz_bank_account', \Stdnum\CZ\BankAccount::class, '00001900001234570710', '19/123457/0710'],
                ['es_ccc', \Stdnum\ES\Ccc::class, '00120345030000067890', '0012/0345/03/0000067890'],
                ['au_bsb', \Stdnum\AU\Bsb::class, '012345', '012/345'],
                ['in_din', \Stdnum\IN\Din::class, '00000000', '00A00000'],
                ['us_ptin', \Stdnum\US\Ptin::class, 'P12345678', 'S12345678'],
                ['in_epic', \Stdnum\IN\Epic::class, 'QZX0000007', 'QZX00000X7'],
                ['ph_pcn', \Stdnum\PH\Pcn::class, '0000000000000007', '0000-0000-0000-X007'],
                ['co_nuip', \Stdnum\CO\Nuip::class, '2000000007', '123456789', 'invalid_length'],
                ['et_fin', \Stdnum\ET\Fin::class, '000000000007', '00000000000A'],
                ['in_cin', \Stdnum\IN\Cin::class, 'U01122GJ2022PTC134712', 'U01122GJ2022PT0134712'],
                ['hk_brn', \Stdnum\HK\Brn::class, 'C0012345', 'C0012F45'],
                ['nl_kvk', \Stdnum\NL\Kvk::class, '00001234', '000A1234'],
                ['ae_trn', \Stdnum\AE\Trn::class, '001234567890000', '1234567890', 'invalid_length'],
                ['de_leitweg_id', \Stdnum\DE\LeitwegId::class, '04011000-1234512345-06', '04011000-1234512345-07', 'invalid_checksum'],
                ['ru_ogrn', \Stdnum\RU\Ogrn::class, '1037700000030', '103770000003!'],
                ['ar_cuit', \Stdnum\AR\Cuit::class, '30160000011', '3016000001!'],
                ['tw_ubn', \Stdnum\TW\Ubn::class, '04595252', '0459525!'],
                ['cn_uscc', \Stdnum\CN\Uscc::class, '91350100M000100Y43', '91350100M000100Y4!'],
                ['sg_uen', \Stdnum\SG\Uen::class, 'T09LL0001B', 'T09LL0001!'],
                ['kr_brn', \Stdnum\KR\Brn::class, '1018100016', '101810001!'],
                ['tr_vkn', \Stdnum\TR\Vkn::class, '1230005284', '123000528!'],
                ['gh_passport', \Stdnum\GH\Passport::class, 'H0000042', 'H000004<'],
                ['tz_passport', \Stdnum\TZ\Passport::class, 'TZZ000042', 'TZZ00004<'],
                ['ao_passport', \Stdnum\AO\Passport::class, 'N0000042', 'N000004<'],
                ['tt_passport', \Stdnum\TT\Passport::class, 'TA000042', 'TA00004<'],
                ['uy_passport', \Stdnum\UY\Passport::class, 'D000042', 'D00004<'],
                ['fj_passport', \Stdnum\FJ\Passport::class, '000042', '00004<'],
                ['jm_passport', \Stdnum\JM\Passport::class, 'A0000042', 'A000004<'],
                ['dz_passport', \Stdnum\DZ\Passport::class, '0000042', '000004<'],
                ['lk_passport', \Stdnum\LK\Passport::class, 'N0000042', 'N000004<'],
                ['af_passport', \Stdnum\AF\Passport::class, 'O0000042', 'O000004<'],
                ['sn_passport', \Stdnum\SN\Passport::class, '000042', '00004<'],
                ['tn_passport', \Stdnum\TN\Passport::class, 'Y000042', 'Y00004<'],
                ['zm_passport', \Stdnum\ZM\Passport::class, 'ZN000042', 'ZN00004<'],
                ['do_passport', \Stdnum\DO\Passport::class, 'SC0000420', 'SC000042<'],
                ['ht_passport', \Stdnum\HT\Passport::class, 'PP0000042', 'PP000004<'],
                ['cu_passport', \Stdnum\CU\Passport::class, 'B000042', 'B00004<'],
                ['ci_passport', \Stdnum\CI\Passport::class, '58CI00042', '58CI0004<'],
                ['bs_passport', \Stdnum\BS\Passport::class, 'ER0000042', 'ER000004<'],
                ['ve_passport', \Stdnum\VE\Passport::class, '000000042', '00000004<'],
                ['gt_passport', \Stdnum\GT\Passport::class, '000000042', '00000004<'],
                ['ag_passport', \Stdnum\AG\Passport::class, 'A000042', 'A00004<'],
                ['lb_passport', \Stdnum\LB\Passport::class, 'RL0000042', 'RL000004<'],
                ['om_passport', \Stdnum\OM\Passport::class, '00000042', '0000004<'],
                ['ws_passport', \Stdnum\WS\Passport::class, 'T161042', 'T16104<'],
                ['gy_passport', \Stdnum\GY\Passport::class, 'R0000042', 'R000004<'],
                ['kh_passport', \Stdnum\KH\Passport::class, 'N0000042', 'N000004<'],
                ['cr_passport', \Stdnum\CR\Passport::class, '102340056', '10234005<'],
                ['sv_passport', \Stdnum\SV\Passport::class, 'A00000042', 'A0000004<'],
                ['tj_passport', \Stdnum\TJ\Passport::class, '000000042', '00000004<'],
                ['bz_passport', \Stdnum\BZ\Passport::class, 'P0000042', 'P000004<'],
                ['gd_passport', \Stdnum\GD\Passport::class, 'G0000047', 'G000004<'],
                ['ye_passport', \Stdnum\YE\Passport::class, '00000042', '0000004<'],
                ['dm_passport', \Stdnum\DM\Passport::class, 'R0000042', 'R000004<'],
                ['py_passport', \Stdnum\PY\Passport::class, 'A014682', 'A01468<'],
                ['ec_passport', \Stdnum\EC\Passport::class, 'B1463001', 'B146300<'],
                ['la_passport', \Stdnum\LA\Passport::class, 'P0000042', 'P000004<'],
                ['qa_passport', \Stdnum\QA\Passport::class, '00012345', '0001234A'],
                ['my_passport', \Stdnum\MY\Passport::class, 'A00000001', 'A0000000X'],
                ['th_passport', \Stdnum\TH\Passport::class, 'AA0000001', 'AA000000X'],
                ['za_passport', \Stdnum\ZA\Passport::class, 'A00123456', 'E00123456'],
                ['ng_passport', \Stdnum\NG\Passport::class, 'A00000001', 'A0000000X'],
                ['az_passport', \Stdnum\AZ\Passport::class, 'C00000001', 'C0000000X'],
                ['kz_passport', \Stdnum\KZ\Passport::class, 'N00000001', 'N0000000X'],
                ['uz_passport', \Stdnum\UZ\Passport::class, 'AA0000001', 'AA000000X'],
                ['md_passport', \Stdnum\MD\Passport::class, 'BP0000000', 'BP000000X'],
                ['ua_passport', \Stdnum\UA\Passport::class, 'GR000000', 'GR00000X'],
                ['rs_passport', \Stdnum\RS\Passport::class, '000123456', '00012345X'],
                ['no_passport', \Stdnum\NO\Passport::class, 'CCC002251', 'CCC00225X'],
                ['ch_passport', \Stdnum\CH\Passport::class, 'X0000001', 'I0000001'],
                ['ao_nif', \Stdnum\AO\Nif::class, '5000000427', '000000000X', 'invalid_format'],
                ['ba_vat', \Stdnum\BA\Vat::class, '100000000017', '10000000001X', 'invalid_format'],
                ['bh_vat', \Stdnum\BH\Vat::class, '200000000710003', '20000000071000X', 'invalid_format'],
                ['bo_ci', \Stdnum\BO\Ci::class, '0000042-1B', '0000042-1B LP', 'invalid_format'],
                ['gt_cui', \Stdnum\GT\Cui::class, '0000042000099', '0000-04200-0099', 'invalid_format'],
                ['pe_ce', \Stdnum\PE\Ce::class, '000000042', '000-000-042', 'invalid_format'],
                ['py_cedula', \Stdnum\PY\Cedula::class, '000042B', '42-AB', 'invalid_format'],
                ['rs_jmbg', \Stdnum\RS\Jmbg::class, '2902000704998', '290200070499X', 'invalid_format'],
                ['tz_nin', \Stdnum\TZ\Nin::class, '00000000000000004217', '00000000-00000-00042-0X', 'invalid_format'],
                ['uy_nie', \Stdnum\UY\Nie::class, '900000427', '800000427', 'invalid_component'],
                ['ba_jib', \Stdnum\BA\Jib::class, '4200000000017', '420000000001X', 'invalid_format'],
                ['ba_jmbg', \Stdnum\BA\Jmbg::class, '2902000014998', '290200001499X', 'invalid_format'],
                ['ca_bc_pst', \Stdnum\CA\BcPst::class, 'PST12345678', 'PST 1234 5678', 'invalid_format'],
                ['ca_qst', \Stdnum\CA\Qst::class, '1234567890TQ0001', '1234567890RT0001', 'invalid_format'],
                ['ge_nid', \Stdnum\GE\Nid::class, '01001000042', '0100100004X', 'invalid_format'],
                ['global_bitcoin', \Stdnum\Global\Bitcoin::class, 'bc1qw508d6qejxtdg4y5r3zarvary0c5xw7kv8f3t4', 'bc1qw508d6qejxtdg4y5r3zarvary0c5xw7kv8f3t5', 'invalid_checksum'],
                ['np_nid', \Stdnum\NP\Nid::class, '0000042007', '000004200X', 'invalid_format'],
                ['za_vat', \Stdnum\ZA\Vat::class, '4291163592', 'ZA4291163592', 'invalid_format'],
                ['be_eid', \Stdnum\BE\Eid::class, '595000004260', '615000004260', 'invalid_component'],
                ['ca_bc_phn', \Stdnum\CA\BcPhn::class, '9698658215', '9698658214', 'invalid_checksum'],
                ['es_cae', \Stdnum\ES\Cae::class, 'ES00001C1007Q', 'ES00001C10070', 'invalid_format'],
                ['eu_oss', \Stdnum\EU\Oss::class, 'IM0400000173', 'IM040000017X', 'invalid_format'],
                ['fi_veronumero', \Stdnum\FI\Veronumero::class, '000000000017', '00000000001X', 'invalid_format'],
                ['sn_ninea', \Stdnum\SN\Ninea::class, '000000007', '00000000X', 'invalid_format'],
                ['gn_nifp', \Stdnum\GN\Nifp::class, '000000422', '000000423', 'invalid_checksum'],
                ['tn_mf', \Stdnum\TN\Mf::class, '0000042JAE042', '0000042J//A/E/042'],
                ['cr_dimex', \Stdnum\CR\Dimex::class, '10000000007', '1000000000X'],
                ['li_peid', \Stdnum\LI\Peid::class, '000000000017', '00000000001X'],
                ['cu_ni', \Stdnum\CU\Ni::class, '00133190001', '0013319000X'],
                ['sm_coe', \Stdnum\SM\Coe::class, 'SM00042', 'SM 00042'],
                ['gb_upn', \Stdnum\GB\Upn::class, 'H801200001001', 'J801200001001', 'invalid_checksum'],
                ['global_meid', \Stdnum\Global\Meid::class, 'AF0123450ABCDE', 'AF0123450ABCDEF', 'invalid_checksum'],
                ['az_voen', \Stdnum\AZ\Voen::class, '0000000421', '0000000423', 'invalid_component'],
            ] as $case) {
                [$property, $class, $raw, $invalid, $reason] = $case + [4 => 'invalid_format'];
                $input = json_encode(['identifiers' => [$property => $raw]], JSON_THROW_ON_ERROR);
                $envelope = $serializer->deserialize($input, IdentifierEnvelope::class, 'json');
                self::assertInstanceOf($class, $envelope->identifiers->$property);
                self::assertSame($raw, $envelope->identifiers->$property->compact());
                $masked = json_decode($serializer->serialize($envelope, 'json', ['stdnum_representation' => 'masked']), true, flags: JSON_THROW_ON_ERROR);
                self::assertSame(str_repeat('*', strlen($raw)), $masked['identifiers'][$property]);
                $canonical = $serializer->serialize($envelope, 'json');
                self::assertSame($raw, json_decode($canonical, true, flags: JSON_THROW_ON_ERROR)['identifiers'][$property]);
                $again = $serializer->deserialize($canonical, IdentifierEnvelope::class, 'json');
                self::assertInstanceOf($class, $again->identifiers->$property);
                self::assertSame($raw, $again->identifiers->$property->compact());
                $null = $serializer->deserialize(json_encode(['identifiers' => [$property => null]], JSON_THROW_ON_ERROR), IdentifierEnvelope::class, 'json');
                self::assertNull($null->identifiers->$property);
                try {
                    $serializer->deserialize(json_encode(['identifiers' => [$property => $invalid]], JSON_THROW_ON_ERROR), IdentifierEnvelope::class, 'json');
                    self::fail('Invalid identifier syntax must not populate a typed DTO.');
                } catch (IdentifierSerializationException $error) {
                    self::assertSame($reason, $error->reason);
                    self::assertNull($error->getPrevious());
                    self::assertStringNotContainsString($invalid, $error->getMessage());
                }
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testBrazilianDtosPreserveCpfAndBothCnpjVariantsWithSelectedMasks(): void
    {
        $kernel = new Kernel(serializer: true);
        try {
            $kernel->boot();
            $serializer = $kernel->getContainer()->get('stdnum_test.serializer');
            foreach ([
                ['br_cpf', \Stdnum\BR\Cpf::class, '000.000.001-91', '00000000191', '0*********1'],
                ['br_cnpj', \Stdnum\BR\Cnpj::class, '00.000.000/0001-91', '00000000000191', '**************'],
                ['br_cnpj', \Stdnum\BR\Cnpj::class, '12.ABC.345/01DE-35', '12ABC34501DE35', '**************'],
                ['br_cnpj', \Stdnum\BR\Cnpj::class, '00.000.000/E08G-12', '00000000E08G12', '**************'],
            ] as [$property, $class, $input, $raw, $mask]) {
                $json = json_encode(['identifiers' => [$property => $input]], JSON_THROW_ON_ERROR);
                $envelope = $serializer->deserialize($json, IdentifierEnvelope::class, 'json');
                self::assertInstanceOf($class, $envelope->identifiers->$property);
                self::assertSame($raw, $envelope->identifiers->$property->compact());
                $masked = json_decode($serializer->serialize($envelope, 'json', ['stdnum_representation' => 'masked']), true, flags: JSON_THROW_ON_ERROR);
                self::assertSame($mask, $masked['identifiers'][$property]);
                $canonical = $serializer->serialize($envelope, 'json');
                self::assertSame($raw, json_decode($canonical, true, flags: JSON_THROW_ON_ERROR)['identifiers'][$property]);
                $again = $serializer->deserialize($canonical, IdentifierEnvelope::class, 'json');
                self::assertInstanceOf($class, $again->identifiers->$property);
                self::assertSame($raw, $again->identifiers->$property->compact());
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testPanNullableDtosSelectMaskAndDefaultCanonicalOutput(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\PaymentCardPan::class));
        $kernel = new Kernel(serializer: true);
        try {
            $kernel->boot();
            $serializer = $kernel->getContainer()->get('stdnum_test.serializer');
            $input = '{"identifiers":{"global_payment_card_pan":"0000000000000000"}}';
            $envelope = $serializer->deserialize($input, IdentifierEnvelope::class, 'json');
            self::assertInstanceOf(\Stdnum\Global\PaymentCardPan::class, $envelope->identifiers->global_payment_card_pan);
            self::assertSame('0000000000000000', $envelope->identifiers->global_payment_card_pan->compact());
            $masked = $serializer->serialize($envelope, 'json', ['stdnum_representation' => 'masked']);
            self::assertSame('************0000', json_decode($masked, true, flags: JSON_THROW_ON_ERROR)['identifiers']['global_payment_card_pan']);
            self::assertStringNotContainsString('0000000000000000', $masked);
            $canonical = $serializer->serialize($envelope, 'json');
            self::assertSame('0000000000000000', json_decode($canonical, true, flags: JSON_THROW_ON_ERROR)['identifiers']['global_payment_card_pan']);
            $null = $serializer->deserialize('{"identifiers":{"global_payment_card_pan":null}}', IdentifierEnvelope::class, 'json');
            self::assertNull($null->identifiers->global_payment_card_pan);
            try {
                $serializer->deserialize('{"identifiers":{"global_payment_card_pan":"0000000000000001"}}', IdentifierEnvelope::class, 'json');
                self::fail('The synthetic final-digit fault must not deserialize.');
            } catch (IdentifierSerializationException $error) {
                self::assertSame('invalid_checksum', $error->reason);
                self::assertNull($error->getPrevious());
                self::assertStringNotContainsString('0000000000000001', $error->getMessage());
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testEoriDtoMasksEveryNationalCharacterAndKeepsCanonicalStorage(): void
    {
        self::assertTrue(class_exists(\Stdnum\EU\Eori::class));
        $kernel = new Kernel(serializer: true);
        try {
            $kernel->boot();
            $serializer = $kernel->getContainer()->get('stdnum_test.serializer');
            foreach (['GB123456789000', 'XI123456789000', 'GB123456789000123'] as $raw) {
                $envelope = new IdentifierEnvelope();
                $envelope->identifiers->eu_eori = \Stdnum\EU\Eori::parse($raw);
                $masked = json_decode($serializer->serialize($envelope, 'json', ['stdnum_representation' => 'masked']), true, flags: JSON_THROW_ON_ERROR);
                self::assertSame(substr($raw, 0, 2).str_repeat('*', strlen($raw) - 2), $masked['identifiers']['eu_eori']);
                $canonical = $serializer->serialize($envelope, 'json');
                self::assertSame($raw, json_decode($canonical, true, flags: JSON_THROW_ON_ERROR)['identifiers']['eu_eori']);
                $again = $serializer->deserialize(json_encode(['identifiers' => ['eu_eori' => $raw]], JSON_THROW_ON_ERROR), IdentifierEnvelope::class, 'json');
                self::assertSame(\Stdnum\EU\Eori::class, $again->identifiers->eu_eori::class);
                self::assertSame($raw, $again->identifiers->eu_eori->compact());
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testGlnAndSsccNullableDtosPreserveKeyTypesAndSelectedMasks(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Gln::class));
        self::assertTrue(class_exists(\Stdnum\Global\Sscc::class));
        $kernel = new Kernel(serializer: true);
        try {
            $kernel->boot();
            $serializer = $kernel->getContainer()->get('stdnum_test.serializer');
            foreach ([
                ['global_gln', \Stdnum\Global\Gln::class, '0000000000000', '0***********0'],
                ['global_sscc', \Stdnum\Global\Sscc::class, '000000000000000000', '0****************0'],
            ] as [$property, $class, $raw, $mask]) {
                $envelope = new IdentifierEnvelope();
                $envelope->identifiers->$property = $class::parse($raw);
                $masked = json_decode($serializer->serialize($envelope, 'json', ['stdnum_representation' => 'masked']), true, flags: JSON_THROW_ON_ERROR);
                self::assertSame($mask, $masked['identifiers'][$property]);
                $canonical = $serializer->serialize($envelope, 'json');
                self::assertSame($raw, json_decode($canonical, true, flags: JSON_THROW_ON_ERROR)['identifiers'][$property]);
                $input = json_encode(['identifiers' => [$property => $raw]], JSON_THROW_ON_ERROR);
                $again = $serializer->deserialize($input, IdentifierEnvelope::class, 'json');
                self::assertSame($class, $again->identifiers->$property::class);
                self::assertSame($raw, $again->identifiers->$property->compact());
                $nullInput = json_encode(['identifiers' => [$property => null]], JSON_THROW_ON_ERROR);
                self::assertNull($serializer->deserialize($nullInput, IdentifierEnvelope::class, 'json')->identifiers->$property);
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testDoiNullableDtoPreservesUnicodeAndMasksHttpOutput(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Doi::class));
        $kernel = new Kernel(serializer: true);
        try {
            $kernel->boot();
            $serializer = $kernel->getContainer()->get('stdnum_test.serializer');
            $envelope = new IdentifierEnvelope();
            $envelope->identifiers->global_doi = \Stdnum\Global\Doi::parse('https://doi.org/10.1000/%C3%84%2F0000');
            $raw = "10.1000/\u{00C4}/0000";
            $masked = json_decode($serializer->serialize($envelope, 'json', ['stdnum_representation' => 'masked']), true, flags: JSON_THROW_ON_ERROR);
            self::assertSame(str_repeat('*', strlen($raw)), $masked['identifiers']['global_doi']);
            $canonical = $serializer->serialize($envelope, 'json');
            self::assertSame($raw, json_decode($canonical, true, flags: JSON_THROW_ON_ERROR)['identifiers']['global_doi']);
            $input = '{"identifiers":{"global_doi":"https://doi.org/10.1000/%C3%84%2F0000"}}';
            $again = $serializer->deserialize($input, IdentifierEnvelope::class, 'json');
            self::assertSame(\Stdnum\Global\Doi::class, $again->identifiers->global_doi::class);
            self::assertSame($raw, $again->identifiers->global_doi->compact());
            self::assertNull($serializer->deserialize('{"identifiers":{"global_doi":null}}', IdentifierEnvelope::class, 'json')->identifiers->global_doi);
        } finally {
            $kernel->shutdown();
        }
    }

    public function testIsanNullableDtosPreserveWorkAndVersionSelectionsAndSelectedMasks(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Isan::class));
        self::assertTrue(class_exists(\Stdnum\Global\Visan::class));
        $kernel = new Kernel(serializer: true);
        try {
            $kernel->boot();
            $serializer = $kernel->getContainer()->get('stdnum_test.serializer');
            foreach ([
                ['global_isan', \Stdnum\Global\Isan::class, '000000003A8D0000Z', 'ISAN 0000-0000-3A8D-0000-Z', '0***************Z'],
                ['global_visan', \Stdnum\Global\Visan::class, '000000003A8D0000Z000000006', 'ISAN 0000-0000-3A8D-0000-Z-0000-0000-6', '0************************6'],
            ] as [$property, $class, $raw, $printed, $mask]) {
                $envelope = new IdentifierEnvelope();
                $envelope->identifiers->$property = $class::parse($printed);
                $masked = json_decode($serializer->serialize($envelope, 'json', ['stdnum_representation' => 'masked']), true, flags: JSON_THROW_ON_ERROR);
                self::assertSame($mask, $masked['identifiers'][$property]);
                $canonical = $serializer->serialize($envelope, 'json');
                self::assertSame($raw, json_decode($canonical, true, flags: JSON_THROW_ON_ERROR)['identifiers'][$property]);
                $printedInput = json_encode(['identifiers' => [$property => $printed]], JSON_THROW_ON_ERROR);
                $again = $serializer->deserialize($printedInput, IdentifierEnvelope::class, 'json');
                self::assertSame($class, $again->identifiers->$property::class);
                self::assertSame($raw, $again->identifiers->$property->compact());
                $nullInput = json_encode(['identifiers' => [$property => null]], JSON_THROW_ON_ERROR);
                self::assertNull($serializer->deserialize($nullInput, IdentifierEnvelope::class, 'json')->identifiers->$property);
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testOrcidNullableDtoPreservesPublicIdentityTypeAndSelectedMask(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Orcid::class));
        $kernel = new Kernel(serializer: true);
        try {
            $kernel->boot();
            $serializer = $kernel->getContainer()->get('stdnum_test.serializer');
            $envelope = new IdentifierEnvelope();
            $envelope->identifiers->global_orcid = \Stdnum\Global\Orcid::parse('https://orcid.org/0000-0000-0000-001X');
            $masked = json_decode($serializer->serialize($envelope, 'json', ['stdnum_representation' => 'masked']), true, flags: JSON_THROW_ON_ERROR);
            self::assertSame('0**************X', $masked['identifiers']['global_orcid']);
            $uriOutput = $serializer->serialize($envelope, 'json', ['stdnum_representation' => \Stdnum\Global\OrcidFormat::Uri]);
            self::assertSame('https://orcid.org/0000-0000-0000-001X', json_decode($uriOutput, true, flags: JSON_THROW_ON_ERROR)['identifiers']['global_orcid']);
            $canonical = $serializer->serialize($envelope, 'json');
            self::assertSame('000000000000001X', json_decode($canonical, true, flags: JSON_THROW_ON_ERROR)['identifiers']['global_orcid']);
            $uriInput = '{"identifiers":{"global_orcid":"https://orcid.org/0000-0000-0000-001X"}}';
            $again = $serializer->deserialize($uriInput, IdentifierEnvelope::class, 'json');
            self::assertSame(\Stdnum\Global\Orcid::class, $again->identifiers->global_orcid::class);
            self::assertSame('000000000000001X', $again->identifiers->global_orcid->compact());
            self::assertNull($serializer->deserialize('{"identifiers":{"global_orcid":null}}', IdentifierEnvelope::class, 'json')->identifiers->global_orcid);
        } finally {
            $kernel->shutdown();
        }
    }

    public function testIsniNullableDtoPreservesPublicIdentityTypeAndSelectedMask(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Isni::class));
        $kernel = new Kernel(serializer: true);
        try {
            $kernel->boot();
            $serializer = $kernel->getContainer()->get('stdnum_test.serializer');
            $envelope = new IdentifierEnvelope();
            $envelope->identifiers->global_isni = \Stdnum\Global\Isni::parse('ISNI 0000 0000 0000 001X');
            $masked = json_decode($serializer->serialize($envelope, 'json', ['stdnum_representation' => 'masked']), true, flags: JSON_THROW_ON_ERROR);
            self::assertSame('0**************X', $masked['identifiers']['global_isni']);
            $canonical = $serializer->serialize($envelope, 'json');
            self::assertSame('000000000000001X', json_decode($canonical, true, flags: JSON_THROW_ON_ERROR)['identifiers']['global_isni']);
            $again = $serializer->deserialize($canonical, IdentifierEnvelope::class, 'json');
            self::assertSame(\Stdnum\Global\Isni::class, $again->identifiers->global_isni::class);
            self::assertSame('000000000000001X', $again->identifiers->global_isni->compact());
            self::assertNull($serializer->deserialize('{"identifiers":{"global_isni":null}}', IdentifierEnvelope::class, 'json')->identifiers->global_isni);
        } finally {
            $kernel->shutdown();
        }
    }

    public function testIswcNullableDtoPreservesWorkTypeAndSelectedMask(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Iswc::class));
        $kernel = new Kernel(serializer: true);
        try {
            $kernel->boot();
            $serializer = $kernel->getContainer()->get('stdnum_test.serializer');
            $envelope = new IdentifierEnvelope();
            $envelope->identifiers->global_iswc = \Stdnum\Global\Iswc::parse('ISWC T-034.524.680-1');
            $masked = json_decode($serializer->serialize($envelope, 'json', ['stdnum_representation' => 'masked']), true, flags: JSON_THROW_ON_ERROR);
            self::assertSame('T*********1', $masked['identifiers']['global_iswc']);
            $canonical = $serializer->serialize($envelope, 'json');
            self::assertSame('T0345246801', json_decode($canonical, true, flags: JSON_THROW_ON_ERROR)['identifiers']['global_iswc']);
            $again = $serializer->deserialize($canonical, IdentifierEnvelope::class, 'json');
            self::assertSame(\Stdnum\Global\Iswc::class, $again->identifiers->global_iswc::class);
            self::assertSame('T0345246801', $again->identifiers->global_iswc->compact());
            self::assertNull($serializer->deserialize('{"identifiers":{"global_iswc":null}}', IdentifierEnvelope::class, 'json')->identifiers->global_iswc);
        } finally {
            $kernel->shutdown();
        }
    }

    public function testIsrcNullableDtoPreservesRecordingTypeAndSelectedMask(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Isrc::class));
        $kernel = new Kernel(serializer: true);
        try {
            $kernel->boot();
            $serializer = $kernel->getContainer()->get('stdnum_test.serializer');
            $envelope = new IdentifierEnvelope();
            $envelope->identifiers->global_isrc = \Stdnum\Global\Isrc::parse('ISRC US-X0A-00-00000');
            $masked = json_decode($serializer->serialize($envelope, 'json', ['stdnum_representation' => 'masked']), true, flags: JSON_THROW_ON_ERROR);
            self::assertSame('U**********0', $masked['identifiers']['global_isrc']);
            $canonical = $serializer->serialize($envelope, 'json');
            self::assertSame('USX0A0000000', json_decode($canonical, true, flags: JSON_THROW_ON_ERROR)['identifiers']['global_isrc']);
            $again = $serializer->deserialize($canonical, IdentifierEnvelope::class, 'json');
            self::assertSame(\Stdnum\Global\Isrc::class, $again->identifiers->global_isrc::class);
            self::assertSame('USX0A0000000', $again->identifiers->global_isrc->compact());
            self::assertNull($serializer->deserialize('{"identifiers":{"global_isrc":null}}', IdentifierEnvelope::class, 'json')->identifiers->global_isrc);
        } finally {
            $kernel->shutdown();
        }
    }

    public function testIsmnNullableDtoKeepsCanonicalTypeAndSelectedMask(): void
    {
        self::assertTrue(class_exists(\Stdnum\Global\Ismn::class));
        $kernel = new Kernel(serializer: true);
        try {
            $kernel->boot();
            $serializer = $kernel->getContainer()->get('stdnum_test.serializer');
            $envelope = new IdentifierEnvelope();
            $envelope->identifiers->global_ismn = \Stdnum\Global\Ismn::parse('M000000001');
            $masked = json_decode($serializer->serialize($envelope, 'json', ['stdnum_representation' => 'masked']), true, flags: JSON_THROW_ON_ERROR);
            self::assertSame('9***********1', $masked['identifiers']['global_ismn']);
            $canonical = $serializer->serialize($envelope, 'json');
            self::assertSame('9790000000001', json_decode($canonical, true, flags: JSON_THROW_ON_ERROR)['identifiers']['global_ismn']);
            $again = $serializer->deserialize($canonical, IdentifierEnvelope::class, 'json');
            self::assertSame(\Stdnum\Global\Ismn::class, $again->identifiers->global_ismn::class);
            self::assertSame('9790000000001', $again->identifiers->global_ismn->compact());
            self::assertNull($serializer->deserialize('{"identifiers":{"global_ismn":null}}', IdentifierEnvelope::class, 'json')->identifiers->global_ismn);
        } finally {
            $kernel->shutdown();
        }
    }

    public function testGstHstDtoMasksOnRequestAndRoundtripsNullableAccount(): void
    {
        self::assertTrue(class_exists(\Stdnum\CA\GstHst::class));
        $kernel = new Kernel(serializer: true);
        try {
            $kernel->boot();
            $serializer = $kernel->getContainer()->get('stdnum_test.serializer');
            foreach ([['012345678RT0001', '0********RT***1'], ['000000000RT0000', '0********RT***0'], ['123456789RT9999', '1********RT***9']] as [$raw, $masked]) {
                $envelope = new IdentifierEnvelope();
                $envelope->identifiers->ca_gst_hst = \Stdnum\CA\GstHst::parse($raw);
                $ordinary = json_decode($serializer->serialize($envelope, 'json', ['stdnum_representation' => 'masked']), true, flags: JSON_THROW_ON_ERROR);
                self::assertSame($masked, $ordinary['identifiers']['ca_gst_hst']);
                $canonical = $serializer->serialize($envelope, 'json');
                self::assertSame($raw, json_decode($canonical, true, flags: JSON_THROW_ON_ERROR)['identifiers']['ca_gst_hst']);
                $again = $serializer->deserialize($canonical, IdentifierEnvelope::class, 'json');
                self::assertInstanceOf(\Stdnum\CA\GstHst::class, $again->identifiers->ca_gst_hst);
                self::assertSame($raw, $again->identifiers->ca_gst_hst->compact());
                self::assertSame(substr($raw, 0, 9), $again->identifiers->ca_gst_hst->toBusinessNumber()->value());
                self::assertSame($canonical, $serializer->serialize($again, 'json'));
                self::assertTrue($again->identifiers->ca_gst_hst instanceof \Stdnum\Contract\Fakeable);
                $null = $serializer->deserialize('{"identifiers":{"ca_gst_hst":null}}', IdentifierEnvelope::class, 'json');
                self::assertNull($null->identifiers->ca_gst_hst);
            }
            self::assertSame('012345678RT0001', $serializer->denormalize('012345678 RT 0001', \Stdnum\CA\GstHst::class, 'json')->compact());
            foreach ([[\Stdnum\CA\BusinessNumber::parse('012345678'), 'wrong_identifier_type'], ['123456789RT000', 'invalid_length'], ['123456789RP0001', 'invalid_format']] as [$input, $reason]) {
                try {
                    $serializer->denormalize($input, \Stdnum\CA\GstHst::class, 'json');
                    self::fail('GST HST deserialization must preserve exact account selection.');
                } catch (IdentifierSerializationException $error) {
                    self::assertSame($reason, $error->reason);
                    self::assertNull($error->getPrevious());
                }
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testBusinessNumberDtoMasksOnRequestAndKeepsNullableText(): void
    {
        self::assertTrue(class_exists(\Stdnum\CA\BusinessNumber::class));
        $kernel = new Kernel(serializer: true);
        try {
            $kernel->boot();
            $serializer = $kernel->getContainer()->get('stdnum_test.serializer');
            foreach ([['012345678', '0*******8'], ['000000000', '0*******0'], ['123456789', '1*******9']] as [$raw, $masked]) {
                $envelope = new IdentifierEnvelope();
                $envelope->identifiers->ca_business_number = \Stdnum\CA\BusinessNumber::parse($raw);
                $ordinary = json_decode($serializer->serialize($envelope, 'json', ['stdnum_representation' => 'masked']), true, flags: JSON_THROW_ON_ERROR);
                self::assertSame($masked, $ordinary['identifiers']['ca_business_number']);
                $canonical = $serializer->serialize($envelope, 'json');
                self::assertSame($raw, json_decode($canonical, true, flags: JSON_THROW_ON_ERROR)['identifiers']['ca_business_number']);
                $again = $serializer->deserialize($canonical, IdentifierEnvelope::class, 'json');
                self::assertInstanceOf(\Stdnum\CA\BusinessNumber::class, $again->identifiers->ca_business_number);
                self::assertSame($raw, $again->identifiers->ca_business_number->compact());
                self::assertTrue($again->identifiers->ca_business_number instanceof \Stdnum\Contract\Fakeable);
                $null = $serializer->deserialize('{"identifiers":{"ca_business_number":null}}', IdentifierEnvelope::class, 'json');
                self::assertNull($null->identifiers->ca_business_number);
            }
            foreach ([[\Stdnum\CA\Sin::parse('000000018'), 'wrong_identifier_type'], ['12345678', 'invalid_length'], ['123456789RT0001', 'invalid_format']] as [$input, $reason]) {
                try {
                    $serializer->denormalize($input, \Stdnum\CA\BusinessNumber::class, 'json');
                    self::fail('A BN target must retain the selected lexical contract.');
                } catch (IdentifierSerializationException $error) {
                    self::assertSame($reason, $error->reason);
                    self::assertNull($error->getPrevious());
                }
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testCanadianFormatOnlyTaxNumberDtosMaskOnRequestAndKeepExactNullableTypes(): void
    {
        self::assertTrue(class_exists(\Stdnum\CA\Itn::class));
        self::assertTrue(class_exists(\Stdnum\CA\Ttn::class));
        $kernel = new Kernel(serializer: true);
        try {
            $kernel->boot();
            $serializer = $kernel->getContainer()->get('stdnum_test.serializer');
            foreach ([['ca_itn', \Stdnum\CA\Itn::class, '080000000', 'ca.ttn', '010000000'], ['ca_ttn', \Stdnum\CA\Ttn::class, '010000000', 'ca.itn', '080000000']] as [$property, $class, $raw, $otherId, $otherRaw]) {
                $envelope = new IdentifierEnvelope();
                $envelope->identifiers->$property = $class::parse($raw);
                $masked = json_decode($serializer->serialize($envelope, 'json', ['stdnum_representation' => 'masked']), true, flags: JSON_THROW_ON_ERROR);
                self::assertSame('0*******0', $masked['identifiers'][$property]);
                $canonical = $serializer->serialize($envelope, 'json');
                self::assertSame($raw, json_decode($canonical, true, flags: JSON_THROW_ON_ERROR)['identifiers'][$property]);
                $again = $serializer->deserialize($canonical, IdentifierEnvelope::class, 'json');
                self::assertInstanceOf($class, $again->identifiers->$property);
                self::assertSame($raw, $again->identifiers->$property->compact());
                self::assertTrue($again->identifiers->$property instanceof \Stdnum\Contract\Fakeable);
                $null = $serializer->deserialize('{"identifiers":{"'.$property.'":null}}', IdentifierEnvelope::class, 'json');
                self::assertNull($null->identifiers->$property);
                foreach ([(new IdentifierCodec($otherId))->parse($otherRaw), \Stdnum\CA\Sin::parse('000000018')] as $wrong) {
                    try {
                        $serializer->denormalize($wrong, $class, 'json');
                        self::fail('A different registered object must be refused.');
                    } catch (IdentifierSerializationException $error) {
                        self::assertSame('wrong_identifier_type', $error->reason);
                        self::assertNull($error->getPrevious());
                    }
                }
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testTfnDtoPreservesEightAndNineDigitsWithSelectedMask(): void
    {
        $kernel = new Kernel(serializer: true);
        try {
            $kernel->boot();
            $serializer = $kernel->getContainer()->get('stdnum_test.serializer');
            foreach ([['00000013', '0******3'], ['000000019', '0*******9']] as [$raw, $masked]) {
                $envelope = new IdentifierEnvelope();
                $envelope->identifiers->au_tfn = \Stdnum\AU\Tfn::parse($raw);
                $ordinary = json_decode($serializer->serialize($envelope, 'json', ['stdnum_representation' => 'masked']), true, flags: JSON_THROW_ON_ERROR);
                self::assertSame($masked, $ordinary['identifiers']['au_tfn']);
                self::assertIsString($ordinary['identifiers']['au_tfn']);
                $canonical = $serializer->serialize($envelope, 'json');
                self::assertSame($raw, json_decode($canonical, true, flags: JSON_THROW_ON_ERROR)['identifiers']['au_tfn']);
                $again = $serializer->deserialize($canonical, IdentifierEnvelope::class, 'json');
                self::assertInstanceOf(\Stdnum\AU\Tfn::class, $again->identifiers->au_tfn);
                self::assertSame($raw, $again->identifiers->au_tfn->compact());
                self::assertSame(strlen($raw), strlen($again->identifiers->au_tfn->compact()));
                $null = $serializer->deserialize('{"identifiers":{"au_tfn":null}}', IdentifierEnvelope::class, 'json');
                self::assertNull($null->identifiers->au_tfn);
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testGeneratedTypedDtoHasEveryRegistryClassAndNullableRoundtrip(): void
    {
        self::assertSame(array_column(Registry::all(), 'class'), array_keys(IdentifierSamples::all()));
        self::assertSame(SerializerFixtureGenerator::generate(), file_get_contents(__DIR__.'/RegisteredIdentifiers.generated.php'));
        $properties = (new ReflectionClass(RegisteredIdentifiers::class))->getProperties();
        self::assertSame(array_column(Registry::all(), 'class'), array_map(static fn ($property): string => $property->getType()->getName(), $properties));
        foreach ($properties as $property) {
            self::assertTrue($property->getType()->allowsNull());
        }
        $kernel = new Kernel(serializer: true);
        try {
            $kernel->boot();
            $serializer = $kernel->getContainer()->get('stdnum_test.serializer');
            self::assertInstanceOf(SerializerInterface::class, $serializer);
            $empty = $serializer->serialize(new IdentifierEnvelope(), 'json');
            $restored = $serializer->deserialize($empty, IdentifierEnvelope::class, 'json');
            self::assertSame(array_fill_keys(array_column(Registry::all(), 'id'), null), $this->byId($restored->identifiers));
            $envelope = new IdentifierEnvelope();
            foreach (IdentifierSamples::all() as $class => $sample) {
                $property = str_replace('.', '_', Registry::idFor($class));
                $envelope->identifiers->$property = (new IdentifierCodec($class, now: IdentifierSamples::now()))->parse($sample['valid']);
            }
            $canonical = $serializer->serialize($envelope, 'json');
            $decoded = json_decode($canonical, true, 512, JSON_THROW_ON_ERROR)['identifiers'];
            self::assertCount(count(IdentifierSamples::all()), $decoded);
            $masked = json_decode($serializer->serialize($envelope, 'json', ['stdnum_representation' => 'masked']), true, 512, JSON_THROW_ON_ERROR)['identifiers'];
            self::assertCount(count(IdentifierSamples::all()), $masked);
            $restored = $serializer->deserialize($canonical, IdentifierEnvelope::class, 'json', ['stdnum_representation' => 'canonical']);
            $executed = [];
            foreach (IdentifierSamples::all() as $class => $sample) {
                $id = Registry::idFor($class);
                $property = str_replace('.', '_', $id);
                self::assertSame($sample['canonical'], $decoded[$property]);
                self::assertSame($class, $restored->identifiers->$property::class);
                self::assertSame($sample['canonical'], $restored->identifiers->$property->compact());
                $enum = (new \ReflectionMethod($class, 'format'))->getParameters()[0]->getType()->getName();
                $object = $envelope->identifiers->$property;
                $expected = $class === \Stdnum\EU\Vat::class ? str_repeat('*', strlen($sample['canonical'])) : $object->format(constant($enum.'::Masked'));
                self::assertIsString($masked[$property]);
                self::assertSame($expected, $masked[$property]);
                self::assertNotSame($sample['canonical'], $masked[$property]);
                $executed[] = $class;
            }
            self::assertSame(array_column(Registry::all(), 'class'), $executed);
            self::assertSame('***********', $masked['eu_vat']);
            self::assertSame('0700000005', $decoded['be_vat']);
            self::assertSame('00112233T', $decoded['cy_vat']);
            self::assertIsString($masked['ro_cnp']);
            self::assertCount(1, json_decode($canonical, true, 512, JSON_THROW_ON_ERROR));
        } finally {
            $kernel->shutdown();
        }
    }

    public function testSerializerPriorityHonoursSelectedMaskBeforeCoreJson(): void
    {
        $kernel = new Kernel(serializer: true);
        try {
            $kernel->boot();
            $cnp = new Cnp(IdentifierSamples::all()[Cnp::class]['valid'], IdentifierSamples::now());
            self::assertSame(
                json_encode($cnp->format(\Stdnum\RO\Cnp\Enum\CnpFormat::Masked)),
                $kernel->getContainer()->get('stdnum_test.serializer')->serialize($cnp, 'json', ['stdnum_representation' => 'masked']),
            );
        } finally {
            $kernel->shutdown();
        }
    }

    public static function bundleModes(): iterable
    {
        foreach (['new', 'both', 'both-new-first'] as $mode) {
            yield $mode => [$mode];
        }
    }

    #[DataProvider('bundleModes')]
    public function testSerializerOptInPriorityAndActualWarmupWithCnpBundles(string $mode): void
    {
        $kernel = new Kernel($mode, serializer: true);
        try {
            $kernel->boot();
            $container = $kernel->getContainer();
            $tags = $container->getParameter('stdnum_test.serializer_tags');
            self::assertArrayHasKey(IdentifierNormalizer::class, $tags);
            self::assertCount(1, $tags[IdentifierNormalizer::class]);
            self::assertSame(1000, $tags[IdentifierNormalizer::class][0]['priority']);
            $serializer = $container->get('stdnum_test.serializer');
            $cnp = new Cnp(IdentifierSamples::all()[Cnp::class]['valid'], IdentifierSamples::now());
            self::assertSame(json_encode($cnp->format(\Stdnum\RO\Cnp\Enum\CnpFormat::Masked)), $serializer->serialize($cnp, 'json', ['stdnum_representation' => 'masked']));
            self::assertSame(json_encode($cnp->compact()), $serializer->serialize($cnp, 'json', ['stdnum_representation' => 'canonical']));
            $unrelated = new class () {
                public string $label = 'Application holder';
                public int $count = 2;
            };
            self::assertSame(['label' => 'Application holder', 'count' => 2], json_decode($serializer->serialize($unrelated, 'json'), true));
            $application = new Application($kernel);
            $application->setAutoExit(false);
            $output = new BufferedOutput();
            self::assertSame(0, $application->run(new ArrayInput(['command' => 'cache:warmup', '--no-optional-warmers' => true]), $output), $output->fetch());
            self::assertDirectoryExists($kernel->getCacheDir());
        } finally {
            $kernel->shutdown();
        }
    }

    public function testInstalledSerializerIsStillOptInAndLegacyBundleKeepsItsContract(): void
    {
        foreach (['old', 'new'] as $mode) {
            $kernel = new Kernel($mode, serializer: true, stdnumSerializer: false);
            try {
                $kernel->boot();
                self::assertArrayNotHasKey(IdentifierNormalizer::class, $kernel->getContainer()->getParameter('stdnum_test.serializer_tags'));
                $cnp = new Cnp(IdentifierSamples::all()[Cnp::class]['valid'], IdentifierSamples::now());
                self::assertSame(json_encode($cnp->compact()), $kernel->getContainer()->get('stdnum_test.serializer')->serialize($cnp, 'json'));
            } finally {
                $kernel->shutdown();
            }
        }
    }

    public function testActualSerializerInvalidDirectTargetsNullAndNestedErrorsStayObservable(): void
    {
        $kernel = new Kernel(serializer: true);
        try {
            $kernel->boot();
            $serializer = $kernel->getContainer()->get('stdnum_test.serializer');
            $executed = 0;
            foreach (IdentifierSamples::all() as $class => $sample) {
                foreach ([$sample['invalid'], null, 23, []] as $input) {
                    try {
                        $serializer->deserialize(json_encode($input, JSON_THROW_ON_ERROR), $class, 'json');
                        self::fail('Concrete nonnullable identifier targets must reject invalid input.');
                    } catch (IdentifierSerializationException $exception) {
                        self::assertNull($exception->getPrevious());
                        self::assertSame(Registry::idFor($class), $exception->type);
                        self::assertStringNotContainsString($sample['invalid'], $exception->getMessage());
                    }
                }
                $executed++;
            }
            self::assertSame(count(IdentifierSamples::all()), $executed);
            try {
                $serializer->deserialize('{"identifiers":{"ro_cnp":"1850327414660"}}', IdentifierEnvelope::class, 'json');
                self::fail('A bad nested identifier must fail rather than become null.');
            } catch (IdentifierSerializationException $exception) {
                self::assertSame('identifiers.ro_cnp', $exception->getPath());
                self::assertContains('string', $exception->getExpectedTypes());
                self::assertSame('invalid_checksum', $exception->reason);
                self::assertNull($exception->getPrevious());
            }
            foreach ([['stdnum_type' => 'pl.pesel'], ['stdnum_representation' => 'missing'], ['stdnum_options' => ['unknown' => true]]] as $context) {
                try {
                    $serializer->deserialize('"11111110"', \Stdnum\RO\Vat::class, 'json', $context);
                    self::fail('Invalid context must not be silently accepted.');
                } catch (SerializationConfigurationException $exception) {
                    self::assertNull($exception->getPrevious());
                }
            }
        } finally {
            $kernel->shutdown();
        }
    }

    public function testKernelTranslatorLocalesOverridesAndUnknownCatalogueFallback(): void
    {
        foreach (['en' => 'The identifier has an invalid checksum.', 'ro' => 'Suma de control a identificatorului este incorectă.'] as $locale => $message) {
            foreach ([false, true] as $overrides) {
                $kernel = new Kernel(translation: true, locale: $locale, overrides: $overrides, serializer: true);
                try {
                    $kernel->boot();
                    $serializer = $kernel->getContainer()->get('stdnum_test.serializer');
                    try {
                        $serializer->deserialize('"11111111"', \Stdnum\RO\Vat::class, 'json');
                        self::fail('The constructed bad checksum must fail.');
                    } catch (IdentifierSerializationException $exception) {
                        self::assertSame($overrides ? 'Application override.' : $message, $exception->getMessage());
                        self::assertSame('invalid_checksum', $exception->reason);
                    }
                    $configurationMessages = $locale === 'en'
                        ? ['unsupported_representation' => 'The identifier presentation format is not supported.', 'invalid_target' => 'The target must match the registered identifier class exactly.']
                        : ['unsupported_representation' => 'Formatul de prezentare al identificatorului nu este acceptat.', 'invalid_target' => 'Clasa țintă trebuie să coincidă cu clasa înregistrată pentru identificator.'];
                    foreach ([['stdnum_representation' => 'unknown'], ['stdnum_type' => 'pl.pesel']] as $context) {
                        try {
                            $serializer->deserialize('"11111110"', \Stdnum\RO\Vat::class, 'json', $context);
                            self::fail('Invalid presentation configuration must be observable.');
                        } catch (SerializationConfigurationException $exception) {
                            self::assertSame($overrides && $exception->reason === 'unsupported_representation' ? 'Application presentation override.' : $configurationMessages[$exception->reason], $exception->getMessage());
                            self::assertNull($exception->getPrevious());
                        }
                    }
                    $translator = $kernel->getContainer()->get('stdnum_test.translator');
                    self::assertSame(
                        $locale === 'en' ? 'The identifier could not be validated.' : 'Identificatorul nu a putut fi validat.',
                        \Stdnum\Symfony\Serializer\Messages::text('ro.vat', 'unknown_marker_reason', $translator),
                    );
                    $wrong = new Cnp(IdentifierSamples::all()[Cnp::class]['valid'], IdentifierSamples::now());
                    foreach ([['input' => false, 'reason' => 'invalid_type'], ['input' => $wrong, 'reason' => 'wrong_identifier_type']] as $case) {
                        $expected = $locale === 'en'
                            ? ['invalid_type' => 'The value must be a string or a matching identifier object.', 'wrong_identifier_type' => 'The identifier is of a different type.']
                            : ['invalid_type' => 'Valoarea trebuie să fie un șir de caractere sau un obiect identificator de tipul cerut.', 'wrong_identifier_type' => 'Identificatorul este de alt tip.'];
                        try {
                            $serializer->denormalize($case['input'], \Stdnum\RO\Vat::class, 'json');
                            self::fail('A wrong PHP or registered object type must be rejected.');
                        } catch (IdentifierSerializationException $exception) {
                            self::assertSame($case['reason'], $exception->reason);
                            self::assertSame($expected[$case['reason']], $exception->getMessage());
                            self::assertNull($exception->getPrevious());
                        }
                    }
                    self::assertSame(
                        $locale === 'en' ? 'Install symfony/serializer before enabling stdnum.serializer.enabled.' : 'Instalați symfony/serializer înainte de a activa stdnum.serializer.enabled.',
                        \Stdnum\Symfony\Serializer\Messages::text(null, 'serializer_unavailable', $translator),
                    );
                    $translator->setLocale('zz');
                    try {
                        $serializer->deserialize('null', \Stdnum\RO\Vat::class, 'json');
                        self::fail('Null remains invalid for a concrete target.');
                    } catch (IdentifierSerializationException $exception) {
                        self::assertSame('The value must be a string or a matching identifier object.', $exception->getMessage());
                        self::assertSame('invalid_type', $exception->reason);
                    }
                } finally {
                    $kernel->shutdown();
                }
            }
        }
    }

    /** @return array<string, mixed> */
    private function byId(RegisteredIdentifiers $dto): array
    {
        $result = [];
        foreach (Registry::all() as $entry) {
            $property = str_replace('.', '_', $entry['id']);
            $result[$entry['id']] = $dto->$property;
        }

        return $result;
    }
}
